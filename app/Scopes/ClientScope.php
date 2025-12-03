<?php
/**
 * Created by PhpStorm.
 * User: Muhammad Ahmad Chishti
 * Date: 06/02/2018
 * Time: 3:08 PM
 */

namespace App\Scopes;


use Auth;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

class ClientScope implements Scope
{
    private $clientIds = [];
    public function __construct()
    {
        $clientIds = Auth::user()->clients();
        $count = count($clientIds);
        if ($count > 0)
        {
            $this->clientIds = $clientIds;
        }
    }

    /**
     * Apply the scope to a given Eloquent query builder.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $builder
     * @param  \Illuminate\Database\Eloquent\Model  $model
     * @return void
     */
    public function apply(Builder $builder, Model $model)
    {
        $builder->whereIn($model->getTable() . '.' . $model->getKeyName(), $this->clientIds);
    }
}