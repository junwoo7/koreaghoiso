<?php
echo "<body bgcolor='#c0c0c0'>";
echo "<font face='굴림'>";
echo "<center>";

echo "<h3>📂 보존된 윈도우 파일 목록</h3>";
echo "<table border='2' bgcolor='#ffffff' width='600'>";
echo "<tr><th>파일명</th><th>다운로드</th></tr>";

if (file_exists("db.txt")) {
  $lines = file("db.txt");
  foreach ($lines as $line) {
    list($name, $link) = explode("|", trim($line));
    echo "<tr>";
    echo "<td>$name</td>";
    echo "<td><a href='$link'>받기</a></td>";
    echo "</tr>";
  }
}

echo "</table><br>";
echo "<a href='index.html'>⬅ 메인으로</a>";

echo "</center>";
echo "</font>";
echo "</body>";
?>