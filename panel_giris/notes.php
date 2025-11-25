<?php 

  echo '<h6 class="mb-1">Notes</h6>';
  echo '<p class="mb-0"></p>';
  echo '</div>';
  echo '<div class="card-body contacts_body p-0 dz-scroll" id="DZ_W_Contacts_Body2">';

  $query = "SELECT * FROM notes ORDER BY id DESC";
  $select_note = mysqli_query($baglanti, $query);

  while($row = mysqli_fetch_assoc($select_note)){
    $id = $row['id'];
    $not_basligi = $row['not_basligi'];
    $not_konusu = $row['not_konusu'];
    $not_tarihi = $row['not_tarihi'];

    echo '<ul class="contacts">';
    echo '<li class="active">';
    echo '<div class="d-flex bd-highlight">';  
    echo '<div class="user_info"><a href="note_info.php?notes_id='. $id .'" <span>'. $not_basligi .'</span></a>';
    echo '<p>'. $not_tarihi .'</p>';
    echo '</div>';
    echo '<div class="ms-auto"> <a href="index.php?delete=' . $id . '" class="btn btn-danger btn-xs sharp"><i class="fa fa-trash"></i></a> </div>';
    echo '</div>';
    echo '</li>';
    echo '</ul>';
  }
    echo '</div>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
    echo '</div>';
    echo '</div>';


?>

<?php 
                if(isset($_GET['delete'])){
                    $the_product_id = $_GET['delete'];
                    $query = "DELETE FROM notes WHERE id = {$the_product_id}";
                    $delete_query = mysqli_query($baglanti, $query);
                    ob_end_clean();
                    header("Location: ../panel_giris/index.php");
                    exit();
                }
            ?>

