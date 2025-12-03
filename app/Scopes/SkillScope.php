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

class SkillScope implements Scope
{
    /**
     * The "booting" method of the model.
     * USE IN MODEL FILE.
     * PASTED IN SCOPE FILE FOR FUTURE REFERENCE ONLY
     *
     * @return void
     */
//    protected static function boot()
//    {
//        parent::boot();
//
//        static::addGlobalScope(new ClientScope());
//    }


    private $skillIds = [];
    public function __construct()
    {
        $count = \Auth::user()->skills()->count();
        if ($count > 0)
        {
            foreach (\Auth::user()->skills()->get() as $skill)
            {
                $this->skillIds[] .= $skill->campaign_id;
            }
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
        $builder->whereIn($model->getTable() . '.' . $model->getKeyName(), $this->skillIds);
    }
}