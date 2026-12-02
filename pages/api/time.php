<?php

header('Content-Type: application/json');

echo json_encode(['time' => date(DATE_ATOM)]);
