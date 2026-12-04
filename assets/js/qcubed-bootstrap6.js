(function (window, $) {
    if (window.qcubedBootstrap6) {
        return;
    }

    const imports = new Map();
    const otpInputs = new WeakMap();
    const strengthBindings = new WeakMap();

    function load(url) {
        if (!imports.has(url)) {
            const module = import(url);
            imports.set(url, module);
            module.catch(error => {
                imports.delete(url);
                console.error('Could not load the QCubed Bootstrap 6 module.', error);
            });
        }

        return imports.get(url);
    }

    $.fn.qcubedBs6Otp = function (url) {
        return this.each(function () {
            const input = this;
            const wrapper = input.closest('[data-qcubed-bs6-otp]');
            if (!wrapper) {
                return;
            }

            load(url).then(({ OtpInput }) => {
                if (!input.isConnected || wrapper.querySelector('input') !== input) {
                    return;
                }

                const previousInput = otpInputs.get(wrapper);
                if (previousInput && previousInput !== input) {
                    OtpInput.getInstance(wrapper)?.dispose();
                }
                OtpInput.getOrCreateInstance(wrapper);
                otpInputs.set(wrapper, input);
            }, () => {
                // The shared loader already reports import failures.
            }).catch(error => {
                console.error('Could not initialize the QCubed Bootstrap 6 OTP field.', error);
            });
        });
    };

    $.fn.qcubedBs6Strength = function (url, meterId, messages) {
        return this.each(function () {
            const input = this;
            load(url).then(({ Strength }) => {
                const meter = document.getElementById(meterId);
                if (!meter || !input.isConnected) {
                    return;
                }

                const previous = strengthBindings.get(meter);
                const messageKey = JSON.stringify(messages);
                if (!previous || previous.input !== input || previous.messageKey !== messageKey) {
                    Strength.getInstance(meter)?.dispose();
                }
                const options = { input };
                if (messages && Object.keys(messages).length > 0) {
                    options.messages = { ...Strength.Default.messages, ...messages };
                }
                Strength.getOrCreateInstance(meter, options);
                strengthBindings.set(meter, { input, messageKey });
            }, () => {
                // The shared loader already reports import failures.
            }).catch(error => {
                console.error('Could not initialize the QCubed Bootstrap 6 password strength meter.', error);
            });
        });
    };

    $.fn.qcubedBs6Tooltip = function (url) {
        return this.each(function () {
            const button = this;
            load(url).then(({ Tooltip }) => {
                if (button.isConnected) {
                    Tooltip.getOrCreateInstance(button);
                }
            }, () => {
                // The shared loader already reports import failures.
            }).catch(error => {
                console.error('Could not initialize the QCubed Bootstrap 6 tooltip.', error);
            });
        });
    };

    const tabRoots = new WeakSet();

    $.fn.qcubedBs6Tabs = function (url) {
        return this.each(function () {
            const root = this;
            const selector = '[data-qcubed-bs6-tabs]';
            const ownedByRoot = trigger => trigger.closest(selector) === root;

            if (!tabRoots.has(root)) {
                root.addEventListener('shown.bs.tab', event => {
                    const trigger = event.target;
                    const value = trigger.getAttribute('data-qcubed-tab-value');
                    if (value === null || !ownedByRoot(trigger)) {
                        return;
                    }

                    const hidden = document.getElementById(root.id + '_selected');
                    if (hidden) {
                        hidden.value = value;
                    }
                    window.qc.recordControlModification(root.id, '_TabSelection', value);
                    $(trigger).trigger('shown.bs.tab', [value]);
                });
                tabRoots.add(root);
            }

            load(url).then(({ Tab }) => {
                if (root.isConnected) {
                    $(root).find('[data-bs-toggle="tab"].active').each(function () {
                        if (ownedByRoot(this)) {
                            Tab.getOrCreateInstance(this);
                        }
                    });
                }
            }, () => {
                // The shared loader already reports import failures.
            }).catch(error => {
                console.error('Could not initialize the QCubed Bootstrap 6 tabs.', error);
            });
        });
    };

    const alertElements = new WeakSet();

    $.fn.qcubedBs6Alert = function (url, action) {
        return this.each(function () {
            const element = this;
            if (!alertElements.has(element)) {
                element.addEventListener('closed.bs.alert', () => {
                    window.qc.recordControlModification(element.id, '_Visible', false);
                });
                alertElements.add(element);
                forwardBootstrapEvents(element, ['close.bs.alert', 'closed.bs.alert']);
            }

            if (action === 'close') {
                load(url).then(({ Alert }) => {
                    if (element.isConnected) {
                        return Alert.getOrCreateInstance(element).close();
                    }
                }, () => {
                    // The shared loader already reports import failures.
                }).catch(error => {
                    console.error('Could not close the QCubed Bootstrap 6 alert.', error);
                });
            }
        });
    };

    $.fn.qcubedBs6CarouselAutoplay = function (url) {
        return this.each(function () {
            const element = this;
            load(url).then(({ Carousel }) => {
                if (element.isConnected && element.dataset.bsAutoplay === 'true') {
                    // The module can finish loading after the window load event.
                    Carousel.getOrCreateInstance(element);
                }
            }, () => {
                // The shared loader already reports import failures.
            }).catch(error => {
                console.error('Could not initialize the QCubed Bootstrap 6 carousel.', error);
            });
        });
    };

    $.fn.qcubedBs6Range = function (url) {
        return this.each(function () {
            const input = this;
            const wrapper = input.closest('.form-range');
            const updateProgress = () => {
                const progress = document.getElementById(input.dataset.qcubedProgress || '');
                const bar = progress?.querySelector('.progress-bar');
                if (!bar) {
                    return;
                }
                const percentage = 100 * (input.valueAsNumber - Number(input.min))
                    / (Number(input.max) - Number(input.min));
                progress.setAttribute('aria-valuenow', String(percentage));
                bar.style.width = percentage + '%';
                if (bar.dataset.qcubedProgressLabel === 'true') {
                    bar.textContent = Number(percentage.toFixed(2)) + '%';
                }
            };

            if (input.dataset.qcubedProgress) {
                $(input).off('input.qcubedBs6Range').on('input.qcubedBs6Range', updateProgress);
                updateProgress();
            }

            load(url).then(({ Range }) => {
                if (wrapper && input.isConnected && wrapper.querySelector('input') === input) {
                    Range.getOrCreateInstance(wrapper);
                }
            }, () => {
                // The shared loader already reports import failures.
            }).catch(error => {
                console.error('Could not initialize the QCubed Bootstrap 6 range.', error);
            });
        });
    };

    const datepickers = new WeakMap();

    $(document).on('qposting.qcubedBs6Datepicker', 'form', function (event, callType) {
        if (callType !== 'Ajax') {
            return;
        }

        for (const input of this.elements) {
            const picker = datepickers.get(input);
            if (picker && !input.matches(':disabled')) {
                const value = input.validity.customError
                    ? input.value
                    : picker.getSelectedDates().join(',');
                window.qc.setAdditionalPostVar(input.name || input.id, value);
            }
        }
    });

    $.fn.qcubedBs6Datepicker = function (url) {
        return this.each(function () {
            const element = this;
            load(url).then(({ Datepicker }) => {
                if (!element.isConnected) {
                    return;
                }
                const input = element.matches('input') ? element : element.querySelector('input[type="hidden"]');
                if (input) {
                    datepickers.set(input, Datepicker.getOrCreateInstance(element));
                }
            }, () => {
                // The shared loader already reports import failures.
            }).catch(error => {
                console.error('Could not initialize the QCubed Bootstrap 6 datepicker.', error);
            });
        });
    };

    $.fn.qcubedBs6Toast = function (url, action) {
        return this.each(function () {
            const element = this;
            load(url).then(({ Toast }) => {
                if (!element.isConnected) {
                    return;
                }
                if (action === 'show') {
                    Toast.getOrCreateInstance(element).show();
                } else if (action === 'hide') {
                    Toast.getInstance(element)?.hide();
                }
            }, () => {
                // The shared loader already reports import failures.
            }).catch(error => {
                console.error('Could not update the QCubed Bootstrap 6 toast.', error);
            });
        });
    };

    const forwardedEvents = new WeakSet();

    function forwardBootstrapEvents(element, names) {
        if (forwardedEvents.has(element)) {
            return;
        }

        for (const name of names) {
            element.addEventListener(name, event => {
                if (event.target !== element) {
                    return;
                }
                const forwarded = $.Event(name, { relatedTarget: event.relatedTarget });
                // Calling trigger() would invoke the native dialog.show() as a default action.
                $(element).triggerHandler(forwarded);
                if (forwarded.isDefaultPrevented()) {
                    event.preventDefault();
                }
            });
        }
        forwardedEvents.add(element);
    }

    $.fn.qcubedBs6Dialog = function (url, action, triggerId) {
        return this.each(function () {
            const element = this;
            forwardBootstrapEvents(element, [
                'show.bs.dialog', 'shown.bs.dialog', 'hide.bs.dialog', 'hidden.bs.dialog',
                'hidePrevented.bs.dialog', 'cancel.bs.dialog',
            ]);

            if (!action) {
                return;
            }

            const trigger = triggerId ? document.getElementById(triggerId) : document.activeElement;
            load(url).then(({ Dialog }) => {
                if (!element.isConnected) {
                    return;
                }
                if (action === 'show') {
                    return Dialog.getOrCreateInstance(element).show(trigger);
                }
                if (action === 'hide') {
                    return Dialog.getInstance(element)?.hide();
                }
            }, () => {
                // The shared loader already reports import failures.
            }).catch(error => {
                console.error('Could not update the QCubed Bootstrap 6 dialog.', error);
            });
        });
    };

    window.qcubedBootstrap6 = { load };
})(window, window.jQuery);
