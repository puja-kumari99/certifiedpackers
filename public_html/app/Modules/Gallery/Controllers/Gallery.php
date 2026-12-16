<?php

namespace Modules\Gallery\Controllers;

use App\Controllers\BaseController;
use Modules\Template\Controllers\Template;

class Gallery extends BaseController
{
    public function photo_gallery(): string
    {
        $data = [
            'title'       => 'Photo Gallery | ' . $this->comp['company3'],
            'description' => 'Browse relocation, packing, fleet, and cargo handling photos from ' . $this->comp['company3'] . ' across India.',
            'page'        => 'photo-gallery',
            'module'      => 'Gallery',
            'view_file'   => 'Modules\Gallery\Views\photo_gallery',
        ];

        return Template::layout2($data);
    }

    public function video_gallery(): string
    {
        $videos = [];
        try {
            if ($this->db !== null) {
                $videos = $this->db->table('video_gallery')
                    ->where('status', 1)
                    ->orderBy('auto_id', 'DESC')
                    ->get()
                    ->getResult();
            }
        } catch (\Throwable $e) {
            $videos = [];
        }

        $data = [
            'title'       => 'Video Gallery | ' . $this->comp['company3'],
            'description' => 'Watch cargo handling processes, transport safety standards, and relocation operations at ' . $this->comp['company3'] . '.',
            'page'        => 'video-gallery',
            'module'      => 'Gallery',
            'videos'      => $videos,
            'view_file'   => 'Modules\Gallery\Views\video_gallery',
        ];

        return Template::layout2($data);
    }
}
