<?php

declare(strict_types=1);

namespace Bone\App\View\Extension;

use League\Plates\Engine;
use League\Plates\Extension\ExtensionInterface;

class GoogleMap implements ExtensionInterface
{
    public function register(Engine $engine)
    {
        $engine->registerFunction('googleMap', [$this, 'googleMap']);
    }

    public function googleMap(float $latitude, float $longitude)
    {
        return '<div style="position:relative;width:100%;padding-top:56.25%;overflow:hidden;border-radius:8px;">
          <iframe src="https://www.google.com/maps?q=' . $latitude . '%2C' . $longitude . '&z=17&t=m&output=embed" style="position:absolute;left:0;top:0;width:100%;height:100%;border:0;" frameborder="0" allowfullscreen></iframe>
        </div>';
    }
}
