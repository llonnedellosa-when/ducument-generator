<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ResidentSeeder extends Seeder
{
    public function run(): void
    {
DB::table('residents')->insert([
    ['first_name'=>'Juan','last_name'=>'Dela Cruz','gender'=>'Male','birth_date'=>'1960-01-01','purok'=>'1'],
    ['first_name'=>'Pedro','last_name'=>'Santos','gender'=>'Male','birth_date'=>'2005-04-12','purok'=>'2'],
    ['first_name'=>'Mark','last_name'=>'Reyes','gender'=>'Male','birth_date'=>'1990-06-20','purok'=>'3'],
    ['first_name'=>'Jose','last_name'=>'Garcia','gender'=>'Male','birth_date'=>'2015-08-10','purok'=>'1'],
    ['first_name'=>'Luis','last_name'=>'Torres','gender'=>'Male','birth_date'=>'1985-02-14','purok'=>'2'],

    ['first_name'=>'Maria','last_name'=>'Lopez','gender'=>'Female','birth_date'=>'1970-03-22','purok'=>'1'],
    ['first_name'=>'Ana','last_name'=>'Cruz','gender'=>'Female','birth_date'=>'2008-11-30','purok'=>'3'],
    ['first_name'=>'Grace','last_name'=>'Mendoza','gender'=>'Female','birth_date'=>'1998-05-18','purok'=>'2'],
    ['first_name'=>'Joy','last_name'=>'Ramos','gender'=>'Female','birth_date'=>'2018-09-05','purok'=>'1'],
    ['first_name'=>'Liza','last_name'=>'Flores','gender'=>'Female','birth_date'=>'1955-12-12','purok'=>'3'],
]);

    }
}
