<?php

namespace App\Exports;

use App\Models\Profile;
use Maatwebsite\Excel\Concerns\FromCollection;

class ProfilesExport implements FromCollection
{
    protected $profiles;

    public function __construct($profiles)
    {
        $this->profiles = $profiles;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return Profile::all();
    }
}
