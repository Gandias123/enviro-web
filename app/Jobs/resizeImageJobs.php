<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Image;

class resizeImageJobs implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Create a new job instance.
     *
     * @return void
     */
    private $filename ='';
    private $ratio = '';
    private $storage ='';
    public function __construct($filename,$storage ,$ratio = 2048)
    {
        $this->filename = $filename;
        $this->ratio = $ratio;
        $this->storage = $storage;
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $file  = \Storage::disk($this->storage)->path($this->filename);
       

        try {
            $img = Image::make($file)
                ->orientate();

            $img->resize($this->ratio, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });

            $img->save();
 

        } catch (\Exception $e) {
            $this->fail($e);
        }

    }
}
