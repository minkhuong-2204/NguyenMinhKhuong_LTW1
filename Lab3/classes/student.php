<?Php
class Student
{
    // Properties
    public string $studentId;
    public string $fullName;
    public string $gender;
    public int $birthYear;
    public float $scoreHtml;
    public float $scoreCss;
    public float $scorePhp;
    // Constructor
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
    // =======Methods======
    public function getTotalScore(): float
    {
        return $this->scoreHtml
            + $this->scoreCss
            + $this->scorePhp;
    }
    public function showInfo(): void
    {
        echo "
            <tr>
                <td>{$this->studentId}</td>
                <td>{$this->fullName}</td>
                <td>{$this->gender}</td>
                <td>{$this->birthYear}</td>
                <td>{$this->getAge()}</td>
                <td>{$this->scoreHtml}</td>
                <td>{$this->scoreCss}</td>
                <td>{$this->scorePhp}</td>
                <td>{$this->getTotalScore()}</td>
                <td>{$this->getRank()}</td>
                <td>{$this->getScholarship()}</td>
            </tr>
        ";
    }
    public function getAge(): int
    {
        return (int)date('Y') - $this->birthYear;
    }
    public function getAverage(): float
    {
        return round($this->getTotalScore() / 3, 2);
    }
    public function getRank(): string
    {
        $avg = $this->getAverage();

        if ($avg >= 9.0) {
            return 'Xuất sắc';
        } elseif ($avg >= 8.0) {
            return 'Giỏi';
        } elseif ($avg >= 6.5) {
            return 'Khá';
        } elseif ($avg >= 5.0) {
            return 'Trung bình';
        } else {
            return 'Yếu';
        }
    }
    public function getScholarship(): string
    {
        $avg = $this->getAverage();

        if ($avg >= 8.0 && $this->scoreHtml >= 7.0 && $this->scoreCss >= 7.0 && $this->scorePhp >= 7.0) {
            return 'Đạt học bổng';
        }

        return 'Không';
    }

}
