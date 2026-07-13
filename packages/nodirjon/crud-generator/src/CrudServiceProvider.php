<?php

namespace Nodirjon\CrudGenerator;
use Illuminate\Support\ServiceProvider;
use Nodirjon\CrudGenerator\Commands\MakeCrudCommand;

class CrudServiceProvider extends ServiceProvider
{
    public function boot()
    {
        if($this->app->runningInConsole()){
            $this->commands([
                MakeCrudCommand::class
            ]);
        }
        
    }
}