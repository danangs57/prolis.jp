<?php
return [
    'table' => '商材',
    'name' => '商材名',
    'item_options' => 'オプション',
    'item_attributes' => '属性',

    'item_options.*.name' => 'オプション名',
    'item_options.*.item_option_values' => 'オプション値',
    'item_options.*.item_option_values.*.id' => 'オプション値ID',

    'item_attributes.*.name' => '属性名',
    'item_attributes.*.item_attribute_values' => '属性値',
    'item_attributes.*.item_attribute_values.*.id' => '属性値ID',
];
