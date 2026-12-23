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

    /**
     * @return float
     */
    public function getTotalScore(): float
    {
        return $this->scoreHtml
             + $this->scoreCss
             + $this->scorePhp;
    }

    public function showInfo(): void
    {
        echo "<tr>";

        echo "<td>" . htmlspecialchars($this->studentId) . "</td>";
        echo "<td>" . htmlspecialchars($this->fullName) . "</td>";
        echo "<td>" . htmlspecialchars($this->gender) . "</td>";
        echo "<td>" . $this->birthYear . "</td>";
        echo "<td>" . $this->scoreHtml . "</td>";
        echo "<td>" . $this->scoreCss . "</td>";
        echo "<td>" . $this->scorePhp . "</td>";

        // Gọi phương thức getTotalScore()
        echo "<td>" . $this->getTotalScore() . "</td>";

        echo "</tr>";
    }
}