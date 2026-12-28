<?php

namespace Bale\GupaPanel\Tests;

class DisabledGupaPanelTestCase extends TestCase
{
    protected function defineEnvironment($app): void
    {
        parent::defineEnvironment($app);
        $app['config']->set('gupa-panel.enabled', false);
    }
}
