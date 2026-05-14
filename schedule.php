<?php

header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");

function get_request_verification_token( $url ){
    
    global $cookie;
    
    $ch = curl_init();
    
    curl_setopt( $ch, CURLOPT_URL, $url );
    curl_setopt( $ch, CURLOPT_RETURNTRANSFER, true );
    curl_setopt( $ch, CURLOPT_COOKIEJAR, $cookie );
    curl_setopt( $ch, CURLOPT_COOKIEFILE, $cookie );
    
    $html = curl_exec( $ch );
    curl_close( $ch );
    
    $doc = new DOMDocument();
    @$doc->loadHTML( $html );
    
    $xpath = new DOMXpath( $doc );
    
    $elements = $xpath->query("/html/body/form[@id='AjaxAntiForgeryForm']/input");
    
        if( !$elements->length ){
            
            return false;
            
        }
    
    return $elements->item(0)->getAttribute('value');
        
}

function multiple_threads_request( $nodes ){

    global $cookie;
    
    $mh = curl_multi_init();
    $curl_array = array();
    foreach( $nodes as $i => $url ){
        
        $curl_array[ $i ] = curl_init( strtok( $url, '?' ) );
        curl_setopt( $curl_array[ $i ], CURLOPT_COOKIEJAR, $cookie ); 
        curl_setopt( $curl_array[ $i ], CURLOPT_COOKIEFILE, $cookie );
        curl_setopt( $curl_array[ $i ], CURLOPT_RETURNTRANSFER, true );
        curl_setopt( $curl_array[ $i ], CURLOPT_POST, true );
        curl_setopt( $curl_array[ $i ], CURLOPT_POSTFIELDS, parse_url( $url, PHP_URL_QUERY ) );
        curl_multi_add_handle( $mh, $curl_array[ $i ] );
        
    }
    $running = NULL;
    do {
        usleep( 10000 );
        curl_multi_exec( $mh, $running );
    } while( $running > 0 );

    $res = array();
    foreach( $nodes as $i => $url ){
        $res[ $url ] = curl_multi_getcontent( $curl_array[ $i ] );
    }

    foreach( $nodes as $i => $url ){
        curl_multi_remove_handle( $mh, $curl_array[$i] );
    }
    curl_multi_close( $mh );

    return $res;

}

$urls = [
    [
        'token' => 'https://oakbayrec.perfectmind.com/22950/Clients/BookMe4LandingPages/Facility?facilityId=ad0ca135-e5e4-4703-8e7a-aa4fa512f43f',
        'urls' => [
            'Oak Bay #1' => 'https://oakbayrec.perfectmind.com/22950/Clients/BookMe4LandingPages/FacilityAvailability?facilityId=ad0ca135-e5e4-4703-8e7a-aa4fa512f43f&calendarId=bda8e8a2-9ca8-46d5-8122-d273384445d6&daysCount=5&duration=30&serviceId=1be46a16-6407-4530-a5f6-bf97096ed5d5&durationIds=833ba85f-b5d2-480c-a2c7-3b85f9e3be71&durationIds=145413d1-694d-4438-90dd-8b9c6367ca66&durationIds=0ee7e5c6-aebf-44e6-9611-3d30b96b7973&durationIds=9c24350f-306e-4239-a131-2068351c0d57',
            'Oak Bay #2' => 'https://oakbayrec.perfectmind.com/22950/Clients/BookMe4LandingPages/FacilityAvailability?facilityId=ad8f5674-dea9-403e-9bcf-b936d2cf2f6a&calendarId=bda8e8a2-9ca8-46d5-8122-d273384445d6&daysCount=5&duration=30&serviceId=1be46a16-6407-4530-a5f6-bf97096ed5d5&durationIds=833ba85f-b5d2-480c-a2c7-3b85f9e3be71&durationIds=145413d1-694d-4438-90dd-8b9c6367ca66&durationIds=0ee7e5c6-aebf-44e6-9611-3d30b96b7973&durationIds=9c24350f-306e-4239-a131-2068351c0d57',
            'Oak Bay #3' => 'https://oakbayrec.perfectmind.com/22950/Clients/BookMe4LandingPages/FacilityAvailability?facilityId=f9f68ff4-bba7-4a8f-8c16-6fdb1f5ab78b&calendarId=bda8e8a2-9ca8-46d5-8122-d273384445d6&daysCount=5&duration=30&serviceId=1be46a16-6407-4530-a5f6-bf97096ed5d5&durationIds=833ba85f-b5d2-480c-a2c7-3b85f9e3be71&durationIds=145413d1-694d-4438-90dd-8b9c6367ca66&durationIds=0ee7e5c6-aebf-44e6-9611-3d30b96b7973&durationIds=9c24350f-306e-4239-a131-2068351c0d57',
            'Oak Bay #4' => 'https://oakbayrec.perfectmind.com/22950/Clients/BookMe4LandingPages/FacilityAvailability?facilityId=fa4f9e7d-3cbf-43e3-afd7-301b8abc114f&calendarId=bda8e8a2-9ca8-46d5-8122-d273384445d6&daysCount=5&duration=30&serviceId=1be46a16-6407-4530-a5f6-bf97096ed5d5&durationIds=833ba85f-b5d2-480c-a2c7-3b85f9e3be71&durationIds=145413d1-694d-4438-90dd-8b9c6367ca66&durationIds=0ee7e5c6-aebf-44e6-9611-3d30b96b7973&durationIds=9c24350f-306e-4239-a131-2068351c0d57',
            'Oak Bay #5' => 'https://oakbayrec.perfectmind.com/22950/Clients/BookMe4LandingPages/FacilityAvailability?facilityId=d53d696a-8074-468b-8e0b-3a3d4b11a3c3&calendarId=bda8e8a2-9ca8-46d5-8122-d273384445d6&daysCount=5&duration=30&serviceId=1be46a16-6407-4530-a5f6-bf97096ed5d5&durationIds=833ba85f-b5d2-480c-a2c7-3b85f9e3be71&durationIds=145413d1-694d-4438-90dd-8b9c6367ca66&durationIds=0ee7e5c6-aebf-44e6-9611-3d30b96b7973&durationIds=9c24350f-306e-4239-a131-2068351c0d57',
            'Oak Bay #6' => 'https://oakbayrec.perfectmind.com/22950/Clients/BookMe4LandingPages/FacilityAvailability?facilityId=e9fa3422-3b1e-48c0-b0fd-f377fd4dcff1&calendarId=bda8e8a2-9ca8-46d5-8122-d273384445d6&daysCount=5&duration=30&serviceId=1be46a16-6407-4530-a5f6-bf97096ed5d5&durationIds=833ba85f-b5d2-480c-a2c7-3b85f9e3be71&durationIds=145413d1-694d-4438-90dd-8b9c6367ca66&durationIds=0ee7e5c6-aebf-44e6-9611-3d30b96b7973&durationIds=9c24350f-306e-4239-a131-2068351c0d57',
            'Oak Bay #7' => 'https://oakbayrec.perfectmind.com/22950/Clients/BookMe4LandingPages/FacilityAvailability?facilityId=51cd37c4-180f-4b6f-b895-3601bf0b3c4a&calendarId=bda8e8a2-9ca8-46d5-8122-d273384445d6&daysCount=5&duration=30&serviceId=1be46a16-6407-4530-a5f6-bf97096ed5d5&durationIds=833ba85f-b5d2-480c-a2c7-3b85f9e3be71&durationIds=145413d1-694d-4438-90dd-8b9c6367ca66&durationIds=0ee7e5c6-aebf-44e6-9611-3d30b96b7973&durationIds=9c24350f-306e-4239-a131-2068351c0d57',
            'Henderson #1' => 'https://oakbayrec.perfectmind.com/22950/Clients/BookMe4LandingPages/FacilityAvailability?facilityId=0cce5349-7f66-4294-9abc-68361882e5ba&calendarId=62ca683a-d364-4c5c-8ebd-3788eea78868&daysCount=5&duration=30&serviceId=1fd61ea3-8ff4-455a-ae5b-212ace52bd5f&durationIds=924e5a6a-0fec-4cc3-a041-48a853f4c7a8&durationIds=bece6991-649f-4a66-9354-bfac29c3c756',
            'Henderson #2' => 'https://oakbayrec.perfectmind.com/22950/Clients/BookMe4LandingPages/FacilityAvailability?facilityId=e0ead6be-ab09-4e5f-8be7-48e1ab980074&calendarId=62ca683a-d364-4c5c-8ebd-3788eea78868&daysCount=5&duration=30&serviceId=1fd61ea3-8ff4-455a-ae5b-212ace52bd5f&durationIds=924e5a6a-0fec-4cc3-a041-48a853f4c7a8&durationIds=bece6991-649f-4a66-9354-bfac29c3c756',
            'Henderson #3' => 'https://oakbayrec.perfectmind.com/22950/Clients/BookMe4LandingPages/FacilityAvailability?facilityId=504978d8-2114-4dfe-a9f4-6b594f837637&calendarId=62ca683a-d364-4c5c-8ebd-3788eea78868&daysCount=5&duration=30&serviceId=1fd61ea3-8ff4-455a-ae5b-212ace52bd5f&durationIds=924e5a6a-0fec-4cc3-a041-48a853f4c7a8&durationIds=bece6991-649f-4a66-9354-bfac29c3c756',
            'Henderson #4' => 'https://oakbayrec.perfectmind.com/22950/Clients/BookMe4LandingPages/FacilityAvailability?facilityId=60bea65b-2a9d-40ed-9622-8b495038b2e2&calendarId=62ca683a-d364-4c5c-8ebd-3788eea78868&daysCount=5&duration=30&serviceId=8720b183-7fcf-45ee-8424-f6b579e86d8d&durationIds=b621b516-95d7-48d1-9b1d-3da969a660fd',
            'Henderson #5' => 'https://oakbayrec.perfectmind.com/22950/Clients/BookMe4LandingPages/FacilityAvailability?facilityId=890a1765-c416-49b7-8c28-7b9ee21cfb8e&calendarId=62ca683a-d364-4c5c-8ebd-3788eea78868&daysCount=5&duration=30&serviceId=8720b183-7fcf-45ee-8424-f6b579e86d8d&durationIds=b621b516-95d7-48d1-9b1d-3da969a660fd',
            'Henderson #6' => 'https://oakbayrec.perfectmind.com/22950/Clients/BookMe4LandingPages/FacilityAvailability?facilityId=7da0640f-5b3a-40b4-a122-1d0a086be382&calendarId=62ca683a-d364-4c5c-8ebd-3788eea78868&daysCount=5&duration=30&serviceId=8720b183-7fcf-45ee-8424-f6b579e86d8d&durationIds=b621b516-95d7-48d1-9b1d-3da969a660fd',
        ]
    ],
    [
        'token' => 'https://panoramarec.perfectmind.com/22938/Clients/BookMe4LandingPages/Facility?facilityId=70d80c45-a7cf-4584-94fb-bb74f3dbac5d',
        'urls' => [
        	'Panorama #1' => 'https://panoramarec.perfectmind.com/22938/Clients/BookMe4LandingPages/FacilityAvailability?facilityId=70d80c45-a7cf-4584-94fb-bb74f3dbac5d&calendarId=0f26b2f2-7e8f-4b7a-8c03-0f9bf90f535c&daysCount=7&duration=30&serviceId=0fd3ec87-8d68-43a5-94fc-7ec00c883536&durationIds=77c351b2-cce5-4956-9338-000da04b8b4a&durationIds=95f9e5f6-028c-4f57-aae8-12fb4c705674&durationIds=f12d952d-706b-4a80-ad56-1f38a3f31220&durationIds=9c02fcef-7683-4bc5-bd73-2439d204ab16&durationIds=68843ce4-24fd-471c-8bd6-7d9a89a89e7d&durationIds=b89d6fd2-332c-4053-9f24-ab95828379e2',
        	'Panorama #2' => 'https://panoramarec.perfectmind.com/22938/Clients/BookMe4LandingPages/FacilityAvailability?facilityId=998a84a2-e7c5-4aad-9754-88729131c830&calendarId=0f26b2f2-7e8f-4b7a-8c03-0f9bf90f535c&daysCount=7&duration=30&serviceId=0fd3ec87-8d68-43a5-94fc-7ec00c883536&durationIds=77c351b2-cce5-4956-9338-000da04b8b4a&durationIds=95f9e5f6-028c-4f57-aae8-12fb4c705674&durationIds=f12d952d-706b-4a80-ad56-1f38a3f31220&durationIds=9c02fcef-7683-4bc5-bd73-2439d204ab16&durationIds=68843ce4-24fd-471c-8bd6-7d9a89a89e7d&durationIds=b89d6fd2-332c-4053-9f24-ab95828379e2',
            'Panorama #3' => 'https://panoramarec.perfectmind.com/22938/Clients/BookMe4LandingPages/FacilityAvailability?facilityId=d63251ab-5c31-43bf-9cba-c91465b8bdf3&calendarId=0f26b2f2-7e8f-4b7a-8c03-0f9bf90f535c&daysCount=7&duration=30&serviceId=0fd3ec87-8d68-43a5-94fc-7ec00c883536&durationIds=77c351b2-cce5-4956-9338-000da04b8b4a&durationIds=95f9e5f6-028c-4f57-aae8-12fb4c705674&durationIds=f12d952d-706b-4a80-ad56-1f38a3f31220&durationIds=9c02fcef-7683-4bc5-bd73-2439d204ab16&durationIds=68843ce4-24fd-471c-8bd6-7d9a89a89e7d&durationIds=b89d6fd2-332c-4053-9f24-ab95828379e2',
        	'Panorama #4' => 'https://panoramarec.perfectmind.com/22938/Clients/BookMe4LandingPages/FacilityAvailability?facilityId=9ed3d785-b932-46df-a93e-48749b0d4476&calendarId=0f26b2f2-7e8f-4b7a-8c03-0f9bf90f535c&daysCount=7&duration=30&serviceId=0fd3ec87-8d68-43a5-94fc-7ec00c883536&durationIds=77c351b2-cce5-4956-9338-000da04b8b4a&durationIds=95f9e5f6-028c-4f57-aae8-12fb4c705674&durationIds=f12d952d-706b-4a80-ad56-1f38a3f31220&durationIds=9c02fcef-7683-4bc5-bd73-2439d204ab16&durationIds=68843ce4-24fd-471c-8bd6-7d9a89a89e7d&durationIds=b89d6fd2-332c-4053-9f24-ab95828379e2',
        ]
    ]
];

$cookie = tempnam( sys_get_temp_dir(), 'perfectmind_' );

$out = [];
foreach( $urls as $domain ){
    
    if( !$token = get_request_verification_token( $domain['token'] ) )
        continue;
    
    foreach( $domain['urls'] as &$url ){
        
        $url = "{$url}&__RequestVerificationToken={$token}";
        
    }

    $_response = multiple_threads_request( $domain['urls'] );
    $_response = array_combine( array_keys($domain['urls']), array_values($_response) );
    
    foreach( $_response as $court => $json ){
    
        $object = json_decode( $json );
        $host = parse_url( $domain['urls'][ $court ], PHP_URL_HOST );
        parse_str( parse_url( $domain['urls'][ $court ], PHP_URL_QUERY ), $meta );
    
        foreach( $object->availabilities as $date ){
    
            $ts = preg_replace('/\D/', '', $date->Date) / 1000;
    
            foreach( $date->BookingGroups as $group ){
    
                foreach( $group->AvailableSpots as $spot ){
    
                    $out[ $ts ][ $court ][] = $spot;
                    
                    $spot->facilityId = $meta['facilityId'];
                    $spot->calendarId = $meta['calendarId'];
                    $spot->serviceId = $meta['serviceId'];
                    $spot->durationIds = $meta['durationIds'];
                    $spot->host = $host;
                    
                }
    
            }
    
        }
    
    }
    
}

ksort( $out );
/*
foreach( $out as $ts => &$courts ){
    
    foreach( $urls as $court => $url ){
        
        if( !isset($courts[ $court ]) )
            $courts[ $court ] = [];
        
    }
    
    ksort( $courts );
    
}
*/
?>
<html>
    <head>
        <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
        <link rel="preload" as="font" crossorigin="anonymous" href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@300&display=swap">
        <style>
            body {
                padding: 10px;
                background: #fff;
                font-family: 'Open Sans', sans-serif !important;
                font-weight: 300 !important;
                margin-top: 4em;
                background: rgb(255,255,255);
                background: linear-gradient(90deg, rgba(255,255,255,1) 0%, rgba(255,255,238,1) 35%, rgba(251,255,204,1) 100%);
            }
            .header {
                position: fixed;
                top: 0;
                background: #e44341;
                left: 0;
                right: 0;
                padding: 1em;
                color: white;
                z-index: 1;
            }
            table {
                width: max-content;
                font-weight: 300 !important;
            }
            table thead th{
                border-bottom: 1px solid #aaa;
            }
            table tbody th{
                font-weight: 300;
            }
            table tbody td:not(:first-child){
                text-align: center;
                width: 20px;
            }
            table thead tr th:first-child,
            table tbody tr th:first-child {
                width: 120px;
                position: -webkit-sticky; /* Safari */
                position: sticky;
                left: 0px;
                background: #fff;
                box-shadow: -1px 0px #aaa, 1px 0px #aaa;
            }
            table tbody tr:last-child td {
                border-bottom: 1px solid #aaa;
                padding-bottom: 6px;
            }
            table tbody tr td:last-child, table thead tr th:last-child {
                border-right: 1px solid #aaa;
            }
            table thead tr td, table thead tr th, table thead tr th:first-child {
                background: #dfe349;
            }
            td.hour {
                border-left: 1px solid #aaa;
                padding-left: 5px;
                width: 25px;
            }
            th.hour {
                border-left: 1px solid #aaa;
            }
            td.booked {
                font-size: smaller;
            }
            div.wrap {
                max-width: 100%;
                overflow-x: auto;
                position: relative;
                display: inline-block;
                border: 2px solid #aaa;
                margin-bottom: 2em;
                background: rgba(255,255,255,.7);
            }
        </style>
        <script type="text/javascript">
            function bookCourt( event ){
                
                var el = event.target;
                var el_dur = document.getElementById("duration");
                var blocks = el_dur.options[el_dur.selectedIndex].value || 6;
                
                var el_next = el.parentElement;
                for( var i = 1; i < blocks; i++ ){
                    
                    var el_next = el_next.nextSibling;
                    
                    if( el_next == null || el_next.innerText != '_' ){
                        
                        alert('Not enough time to book!');
                        
                        return;
                        
                    }
                    
                }
                
                var baseUrl = '';
                
                if( event.target.getAttribute('data-host') == 'oakbayrec.perfectmind.com' )
                    baseUrl = 'https://oakbayrec.perfectmind.com/22950/';

                if( event.target.getAttribute('data-host') == 'panoramarec.perfectmind.com' )
                    baseUrl = 'https://panoramarec.perfectmind.com/22938/';
                
                window.parent.location.href = baseUrl + 'Clients/BookMe4EventParticipants/FacilityBooking'
                    + '?facilityId=' + event.target.getAttribute('data-facilityId')
                    + '&serviceId=' + event.target.getAttribute('data-serviceId')
                    + '&calendarId=' + event.target.getAttribute('data-calendarId')
                    + '&duration=' + ( blocks * 15 )
                    + '&durationId=' + event.target.getAttribute('data-durationIds')
                    + '&startDateTimeTicks=' + event.target.getAttribute('data-startDateTimeTicks')
                    + '&numberOfAttendees=' + '2'
                    + '&numberOfNight=' + '1'
                    + '&feeType=' + '0'
                    + '&landingPageBackUrl=' + '';
                
            }
        </script>
    </head>
<body>
    
<div class="header">
    30 min increments, &nbsp; book time: <select id="duration">
      <option value="4">60 min</option>
      <option value="6" selected="selected">90 min</option>
      <option value="8">120 min</option>
    </select> <br />
</div>
    
<p>
    x = unavailable, &nbsp; _ = available
    <br />
    official links: 
    <a target="_parent" href="https://oakbayrec.perfectmind.com/22950/Clients/BookMe4FacilityList/List?calendarId=bda8e8a2-9ca8-46d5-8122-d273384445d6&widgetId=93662e86-de2d-4156-96cf-be71d77cbc89&embed=False">oak bay</a>,
    <a target="_parent" href="https://oakbayrec.perfectmind.com/22950/Clients/BookMe4FacilityList/List?calendarId=62ca683a-d364-4c5c-8ebd-3788eea78868&widgetId=93662e86-de2d-4156-96cf-be71d77cbc89&embed=False">henderson</a>,
    <a target="_parent" href="https://panoramarec.perfectmind.com/22938/Clients/BookMe4FacilityList/List?calendarId=0f26b2f2-7e8f-4b7a-8c03-0f9bf90f535c&widgetId=15f6af07-39c5-473e-b053-96653f77a406">panorama</a>
    <br />
    support: contact graham (<a href="sms:1-250-858-6293">sms</a>, <a href="mailto:graham@mcmicken.ca">email</a>)
</p>

<?php
foreach( $out as $ts => $courts ){
    
    $time = new \DateTime( "@{$ts}", new \DateTimeZone('America/Vancouver') );
    
    echo "<h3>{$time->format('l, M jS')}</h3>";

    echo "<div class=\"wrap\"><table><thead><tr><th>Court</th>";

    for( $i = 7; $i < 23; $i = $i + 0.25 ){

        if( $i == floor($i) ){
		$hour = date("ga", strtotime("00-00-00 {$i}:00:00"));
            echo "<th class=\"hour\" colspan=\"4\">{$hour}</th>";

        }

    }

    echo "</tr></thead><tbody>";

    foreach( $courts as $court => $times ){

        echo "<tr><th>{$court}</th>";

        $next = false;

        for( $i = 7; $i < 23; $i = $i + 0.25 ){

            $class = $i == floor($i) ? 'hour' : '';
            
            $free = false;
            foreach( $times as $time ){

                if( $time->Time->TotalHours == $i && $time->Duration->TotalHours >= 0.25 ){

                    if( $time->Duration->TotalHours == 0.5 ){

                        $next = true;

                    }

                    $free = true;
                    
                    break;

                }

            }

            if( $free ){

                if( $time->calendarId )
                    echo "<td class=\"free {$class}\"><a href=\"javascript:;\" onclick=\"bookCourt(event)\" data-facilityId=\"{$time->facilityId}\" data-calendarId=\"{$time->calendarId}\" data-serviceId=\"{$time->serviceId}\" data-durationIds=\"{$time->durationIds}\" data-startDateTimeTicks=\"{$time->Ticks}\" data-host=\"{$time->host}\">_</a></td>";
                else
                    echo "<td class=\"free {$class}\">_</td>";

            }elseif( $next ){
                
                $next = false;

                echo "<td class=\"free {$class}\">_</td>";

            }else{

                echo "<td class=\"booked {$class}\">x</td>";

            }

        }

        $next = false;

        echo "</tr>";

    }

    echo "</tbody></table></div><br />";

}
?>
</body>
</html>
