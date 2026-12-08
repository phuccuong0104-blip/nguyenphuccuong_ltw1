
<?php

class Student
{
    // Properties - Thuộc tính
    public string $studentId;
    public string $fullName;
    public string $gender;
    public int $birthYear;

    public float $scoreHtml;
    public float $scoreCss;
    public float $scorePhp;


    // Constructor - Phương thức khởi tạo
    public function __construct(
        string $studentId,
        string $fullName,
        string $gender,
        int $birthYear,
        float $scoreHtml,
        float $scoreCss,
        float $scorePhp
    ) {
        $this->studentId = $studentId;
        $this->fullName = $fullName;
        $this->gender = $gender;
        $this->birthYear = $birthYear;

        $this->scoreHtml = $scoreHtml;
        $this->scoreCss = $scoreCss;
        $this->scorePhp = $scorePhp;
    }
}

?>
