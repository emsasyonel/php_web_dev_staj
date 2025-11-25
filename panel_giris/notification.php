<?php 
    $sorgu = "SELECT * FROM calisan";
    $calisan = mysqli_query($baglanti, $sorgu);

    while($row = mysqli_fetch_assoc($calisan)){
        $kisi = $row['calisan'];
    }



?> 
<?php 
            $query = "SELECT * FROM cihaz_ekle ORDER BY id DESC";
            $select_code = mysqli_query($baglanti, $query);


            $query = "SELECT * FROM cihaz_takip ORDER BY id DESC";
            $select_product = mysqli_query($baglanti, $query);
            echo '<li class="nav-item dropdown notification_dropdown"> <a class="nav-link" href="javascript:void(0);" role="button" data-bs-toggle="dropdown">';
            echo '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">';
            echo '<path d="M18 8C18 6.4087 17.3679 4.88258 16.2426 3.75736C15.1174 2.63214 13.5913 2 12 2C10.4087 2 8.88258 2.63214 7.75736 3.75736C6.63214 4.88258 6 6.4087 6 8C6 15 3 17 3 17H21C21 17 18 15 18 8Z" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>';
            echo '<path d="M13.73 21C13.5542 21.3031 13.3019 21.5547 12.9982 21.7295C12.6946 21.9044 12.3504 21.9965 12 21.9965C11.6496 21.9965 11.3054 21.9044 11.0018 21.7295C10.6982 21.5547 10.4458 21.3031 10.27 21" stroke="white" stroke-linecap="round" stroke-linejoin="round"></path>';
            echo '</svg>';
            echo '</a>';
            echo '<div class="dropdown-menu dropdown-menu-end">';                
            echo '<div id="DZ_W_Notification1" class="widget-media dz-scroll p-3" style="height:380px;">';
            echo '<ul class="timeline">';

            while($row = mysqli_fetch_assoc($select_product)){
                $id = $row['id'];
                $firma_ismi = $row['firma_adi'];
                $seri_numarasi = $row['SN'];
                $tarih = $row['TARIH'];
                
                echo '<li>';
                echo '<div class="timeline-panel">';
                echo '<div class="media me-2"> <img alt="image" width="50" src="images/avatar/1.jpg"> </div>';
                echo '<div class="media-body">';
                echo '<h6 class="mb-1">'. $seri_numarasi . ' ' . 'eklendi.</h6>';
                echo '<small class="d-block">' . $tarih . '</small> </div>';
                echo '</div>';
                echo '</li>';
            }    
            while($row = mysqli_fetch_assoc($select_code)){
                $id = $row['id'];
                $firma_ismi = $row['sirket_ismi'];
                $cihaz_modeli = $row['cihaz_modeli'];
                $cinsi = $row['cinsi'];
            
            
                echo '<li>';
                echo '<div class="timeline-panel">';
                echo '<div class="media me-2"> <img alt="image" width="50" src="images/avatar/1.jpg"> </div>';
                echo '<div class="media-body">';
                echo '<h6 class="mb-1">'. $firma_ismi . ' ' .'eklendi.</h6>';
                echo '<small class="d-block">' . $cinsi . '</small> </div>';
                echo '</div>';
                echo '</li>';
            }    
            
                echo '</ul>';
                echo '</div>';
                echo '</li>';

       
?>

