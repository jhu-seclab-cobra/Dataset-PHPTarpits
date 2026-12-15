<?php

$bindings = ['published' => $title, 'draft' => &$title];
extract($bindings, EXTR_REFS);
