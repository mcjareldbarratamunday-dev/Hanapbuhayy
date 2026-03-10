function getSkillGap($userSkillsJson, $jobRequiredSkillsJson) {
    $userSkills = json_decode($userSkillsJson, true) ?: [];
    $jobSkills = json_decode($jobRequiredSkillsJson, true) ?: [];
    
    $matched = array_intersect($jobSkills, $userSkills);
    $missing = array_diff($jobSkills, $userSkills);
    
    $resources = [
        "Programming" => "https://www.freecodecamp.org",
        "Data Analysis" => "https://www.coursera.org",
        "Customer Service" => "https://e-tesda.gov.ph"
    ];

    return [
        "matched" => $matched,
        "missing" => array_map(function($skill) use ($resources) {
            return [
                "skill" => $skill,
                "link" => $resources[$skill] ?? "https://www.google.com/search?q=learn+$skill"
            ];
        }, $missing)
    ];
}