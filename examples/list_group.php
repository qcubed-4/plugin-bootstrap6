<?php

require_once __DIR__ . '/qcubed.inc.php';

use QCubed\Action\ActionParams;
use QCubed\Action\Ajax;
use QCubed\Bootstrap6 as Bs;
use QCubed\Control\Label;
use QCubed\Project\Control\FormBase;

class ListGroupForm extends FormBase
{
    private const CONTACTS = [
        'contact-1' => 'Ada Lovelace',
        'contact-2' => 'Alan Turing',
        'contact-3' => 'Grace Hopper',
        'contact-4' => 'Katherine Johnson',
        'contact-5' => 'Margaret Hamilton',
        'contact-6' => 'Edsger Dijkstra',
        'contact-7' => 'Barbara Liskov',
        'contact-8' => 'Donald Knuth',
        'contact-9' => 'Frances Allen',
        'contact-10' => 'Claude Shannon',
        'contact-11' => 'Mary Jackson',
        'contact-12' => 'Dorothy Vaughan',
        'contact-13' => 'Karen Spärck Jones',
        'contact-14' => 'Radia Perlman',
        'contact-15' => 'Jean Sammet',
        'contact-16' => 'John McCarthy',
    ];

    protected Bs\ListGroup $lg;
    protected Label $lblClicked;
    protected Bs\Pager $pager;
    protected Bs\Paginator $paginator;

    protected function formCreate(): void
    {
        $this->lg = new Bs\ListGroup($this);
        $this->lg->setDataBinder('lg_Bind');
        $this->lg->setItemParamsCallback([$this, 'lg_Params']);
        $this->lg->addClickAction(new Ajax('lg_Action'));
        $this->lg->SaveState = true;

        $this->lblClicked = new Label($this);
        $this->lblClicked->Text = 'Select a contact.';
        $this->lblClicked->setHtmlAttribute('role', 'status');

        $this->pager = new Bs\Pager($this);
        $this->pager->ItemsPerPage = 5;
        $this->pager->setHtmlAttribute('aria-label', 'Previous and next contact pages');
        $this->lg->Paginator = $this->pager;

        $this->paginator = new Bs\Paginator($this);
        $this->paginator->setHtmlAttribute('aria-label', 'Contact page numbers');
        $this->lg->PaginatorAlternate = $this->paginator;
    }

    protected function getFormStyles(): array
    {
        return [
            ...parent::getFormStyles(),
            dirname(QCUBED_BASE_URL) . '/qcubed-4/plugin-bootstrap6/assets/bootstrap-6.0.0-alpha.2/dist/css/bootstrap.min.css',
        ];
    }

    protected function lg_Bind(): void
    {
        $this->lg->TotalItemCount = count(self::CONTACTS);
        $this->lg->DataSource = array_slice(array_keys(self::CONTACTS), $this->lg->ItemsOffset, $this->lg->ItemsPerPage);
    }

    public function lg_Params(string $id): array
    {
        return [
            'id' => $id,
            'html' => htmlspecialchars(self::CONTACTS[$id], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
        ];
    }

    protected function lg_Action(ActionParams $params): void
    {
        $id = $params->Param;
        if (is_string($id) && isset(self::CONTACTS[$id])) {
            $this->lblClicked->Text = self::CONTACTS[$id];
        }
    }
}

ListGroupForm::run(ListGroupForm::class, 'list_group.tpl.php');
