<?php
if (!isset($_FILES['file'])) {
  die("파일이 선택되지 않았습니다.");
}

$filename = $_FILES["file"]["name"];
$ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

if ($ext !== "iso" && $ext !== "gho") {
  die("ISO 또는 GHO 파일만 업로드 가능합니다.");
}

$api_key = "16f8cdd5-f307-4f12-867d-5395224ba23c";

/* 🔧 db.txt 자동 생성 */
if (!file_exists("db.txt")) {
  file_put_contents("db.txt", ""); // 빈 내용이지만 파일은 생성됨
}

$ch = curl_init("https://pixeldrain.com/api/file");

curl_setopt($ch, CURLOPT_HTTPHEADER, [
  "Authorization: Basic " . base64_encode(":" . $api_key)
]);

curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, [
  "file" => new CURLFile(
    $_FILES["file"]["tmp_name"],
    "",
    $filename
  )
]);

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
curl_close($ch);

$data = json_decode($response, true);

if (isset($data["id"])) {
  $link = "https://pixeldrain.com/u/" . $data["id"];

  file_put_contents(
    "db.txt",
    $filename . "|" . $link . "\n",
    FILE_APPEND | LOCK_EX
  );

  echo "<body bgcolor='#c0c0c0'><font face='굴림'><center>";
  echo "<p>업로드 완료</p>";
  echo "<a href='$link'>다운로드 링크</a><br><br>";
  echo "<a href='index.html'>돌아가기</a>";
  echo "</center></font></body>";
} else {
  echo "업로드 실패";
}
?>