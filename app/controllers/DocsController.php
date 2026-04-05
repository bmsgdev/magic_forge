<?php

class DocsController extends Controller {
    public function index() {
        $data = [
            'title' => 'Documentation du Framework MVC'
        ];
        $this->view('docs/index', $data);
    }
}
