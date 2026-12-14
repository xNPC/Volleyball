<?php

namespace App\Models;

use App\Orchid\Filters\OrganizationFilter;
use Dyrynda\Database\Support\CascadeSoftDeletes;
use Illuminate\Database\Eloquent\SoftDeletes;
use Orchid\Attachment\Attachable;
use Orchid\Platform\Concerns\Sortable;
use Orchid\Screen\AsSource;
use Orchid\Filters\Filterable;
use Illuminate\Database\Eloquent\Model;

class Tournament extends Model
{
    use AsSource, Filterable, Sortable, SoftDeletes, CascadeSoftDeletes, Attachable;

    protected $cascadeDeletes = ['stages'];

    protected $fetchMethod = 'get';

    protected $fillable = [
        'organization_id',
        'name',
        'volleyball_type',
        'gender',
        'description',
        'start_date',
        'end_date',
        'status',
        'rules',
        'needs_venue',
        'addition_deadline_male',
        'addition_deadline_female',
        'transfer_deadline_male',
        'transfer_deadline_female',
        'transfers_limit',
    ];

    protected $casts = [
        'start_date' => 'date:Y-m-d',
        'end_date' => 'date:Y-m-d',
        'addition_deadline_male' => 'date:Y-m-d',
        'addition_deadline_female' => 'date:Y-m-d',
        'transfer_deadline_male' => 'date:Y-m-d',
        'transfer_deadline_female' => 'date:Y-m-d',
        'needs_venue' => 'boolean',
    ];

    protected $dates = [
        'start_date',
        'end_date',
        'created_at',
        'updated_at',
        'deleted_at'
    ];

    public const STATUS = [
        'planned' => 'Запланирован',
        'ongoing' => 'В процессе',
        'completed' => 'Завершен'
    ];

    public const GENDERS = [
        'male' => 'Мужской',
        'female' => 'Женский',
    ];

    protected $allowedFilters = [
        //'organization_id',
        OrganizationFilter::class
    ];

    /**
     * The attributes for which can use sort in url.
     *
     * @var array
     */
    protected $allowedSorts = [
        'name',
        'start_date',
        'status',
        'organization_id'
    ];

    public function organization()
    {
        return $this->belongsTo(Organization::class, 'organization_id', 'id');
    }

    public function stages()
    {
        return $this->hasMany(TournamentStage::class);
    }

    public function applications()
    {
        return $this->hasMany(TournamentApplication::class);
    }

    public function url() {
        return route('platform.tournaments.edit', $this->id);
    }

    public function scopeActive($query)
    {
        return $query->where('status','planned');
    }

    public function teams()
    {
        return $this->belongsToMany(Team::class, 'tournament_applications', 'tournament_id', 'team_id')
            ->withPivot('status', 'created_at')
            ->withTimestamps()
            ->wherePivotNull('deleted_at');
    }

    /**
     * Принятые команды (с approved заявками)
     */
    public function approvedTeams()
    {
        return $this->teams()->wherePivot('status', 'approved');
    }

    /**
     * Турнирные заявки
     */
    public function tournamentApplications()
    {
        return $this->hasMany(TournamentApplication::class);
    }

    /**
     * Принятые заявки
     */
    public function approvedApplications()
    {
        return $this->tournamentApplications()->where('status', 'approved');
    }

}
