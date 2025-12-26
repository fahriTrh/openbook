<?php

if (!function_exists('getCategoryGradient')) {
    function getCategoryGradient($categoryName)
    {
        $gradients = [
            'Pemrograman' => 'from-blue-400 to-blue-600',
            'Web Development' => 'from-purple-400 to-purple-600',
            'Mobile Development' => 'from-green-400 to-green-600',
            'Data Science' => 'from-yellow-400 to-yellow-600',
            'Desain' => 'from-pink-400 to-pink-600',
            'Bisnis & Marketing' => 'from-red-400 to-red-600',
            'Pengembangan Diri' => 'from-cyan-400 to-cyan-600',
            'Lainnya' => 'from-gray-400 to-gray-600'
        ];

        return $gradients[$categoryName] ?? 'from-indigo-400 to-indigo-600';
    }
}
