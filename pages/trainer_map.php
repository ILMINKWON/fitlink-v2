<?php
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../config/common.php';

?>

<!DOCTYPE html>
  <html lang="ko">
  <head>
    <?php include __DIR__ . '/../includes/head.php'; ?>
    <script src="https://dapi.kakao.com/v2/maps/sdk.js?appkey=<?= $KAKAO_JS_KEY ?>&libraries=services"></script>
  </head>
  <body>

    <div id="map" style="width:100%;height: 800px;;"></div>

      <script>
            kakao.maps.load(function() {
                function callback(data, status) {
                if (status === kakao.maps.services.Status.OK) {
                        data.forEach(function(place) {
                        new kakao.maps.Marker({
                            position: new kakao.maps.LatLng(place.y, place.x),
                            map: map
                        });
                    });
                }
            }

                const container = document.getElementById('map');
                const map = new kakao.maps.Map(container, {
                    center: new kakao.maps.LatLng(37.5665, 126.9780),
                    level: 5
                });
                const ps = new kakao.maps.services.Places();

                navigator.geolocation.getCurrentPosition(

                    //성공
                    function(position){
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;

                        const locPosition = new kakao.maps.LatLng(lat, lng);

                        map.setCenter(locPosition);
                        ps.keywordSearch('헬스장', callback, { location: locPosition, radius: 3000 });

                        new kakao.maps.Marker({
                            map: map,
                            position: locPosition
                        });
                    },
                    //실패
                    function(error){
                        console.error("위치 정보를 가져오는데 실패했습니다.", error);
                    }
                )
          });
      </script>

  </body>
  </html>


