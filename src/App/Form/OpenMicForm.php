<?php

declare(strict_types=1);

namespace Bone\App\Form;

use Bone\Address\Form\AddressFormTrait;
use Del\Form\AbstractForm;
use Del\Form\Field\Submit;
use Del\Form\Field\Text;

class OpenMicForm extends AbstractForm
{
    use AddressFormTrait;

    public function init()
    {
        $name = new Text('name');
        $name->setLabel('Event Name');
        $this->addField($name);
        $description = new Text('description');
        $description->setLabel('Description');
        $this->addField($description);
        $venueName = new Text('venueName');
        $venueName->setLabel('Venue Name');
        $this->addField($venueName);
        $venueDescription = new Text('venueDescription');
        $venueDescription->setLabel('Venue Description');
        $this->addField($venueDescription);
        $this->addAddressFields($this);
        $submit = new Submit('Add');
        $this->addField($submit);
    }
}
