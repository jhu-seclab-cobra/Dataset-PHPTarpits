<?php

$theme['title'] = $input;
// XSS vulnerability
echo $settings['theme']['title'];
// No vulnerability: the template changed only the title
echo $settings['theme']['footer'];
