<?php
  header("Content-Type:application/json");
  $not_found[0] = array("access" => "false");

  if (isset($_GET['appname']))
  {
    $sql = "SELECT permission FROM apppermissions WHERE appname='" . $_GET['appname'] . "'";
    $permission_array = createConnection($sql);
    response(200 , $permission_array);
  } else {
    global $not_found;
    response(404 , $not_found);
  }

  //Call this function to create PDO connection
  function createConnection($sql)
  {
      $host = "furysecurity.ir";
      $dbname = "furysecu_permissions";
      $dbpass = 'OE%TEQy5kqJ)';
      $dbusername = "furysecu_fury";

      try {
          $connection = new PDO("mysql:host=$host;dbname=$dbname",$dbusername,$dbpass);
          $connection->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
          $connection->exec('SET NAMES utf8');
          $prepared=$connection->prepare($sql);
          $prepared->execute();
          $hh = $prepared->fetchAll();
          foreach ($hh as $row) {
            $result_array[0] = array(
              "permission" => $row["permission"] ,
              "alert" => $row["appalert"]
            );
          }
          return $result_array;

      } catch (PDOException $ex)
      {
          global $not_found;
          response(502 , $not_found);
      }
      $connection = null;
  }

  function response($status , $data)
  {
      header("HTTP/1.1 ".$status);

      $json_response = json_encode($data);
      echo $json_response;
  }

 ?>
