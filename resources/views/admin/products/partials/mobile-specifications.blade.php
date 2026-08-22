@php
    $mobile = old('mobile_specifications', isset($product) ? ($product->mobile_specifications ?? []) : []);

    $mobileFieldGroups = [
        'General' => [
            'device_type' => ['Device Type', 'e.g. Smartphone'],
            'release_date' => ['Release Date', 'e.g. 17 March 2025'],
        ],
        'Hardware & Software' => [
            'os_version' => ['OS Version', 'e.g. Android v14'],
            'user_interface' => ['User Interface', 'e.g. Funtouch 14'],
            'chipset' => ['Chipset', 'e.g. Unisoc T7225'],
            'cpu' => ['CPU', 'e.g. Octa-core Cortex-A75 & Cortex-A55'],
            'cpu_cores' => ['CPU Cores', 'e.g. 8 Cores'],
            'architecture' => ['Architecture', 'e.g. 64 bit'],
            'fabrication' => ['Fabrication', 'e.g. 12 nm'],
            'gpu' => ['GPU', 'e.g. Mali-G52 MP1'],
        ],
        'Display' => [
            'display_type' => ['Display Type', 'e.g. IPS LCD'],
            'screen_size' => ['Screen Size', 'e.g. 6.74 inches (17.12 cm)'],
            'resolution' => ['Resolution', 'e.g. 720 × 1600 px (HD+)'],
            'aspect_ratio' => ['Aspect Ratio', 'e.g. 20:9'],
            'pixel_density' => ['Pixel Density', 'e.g. 260 ppi'],
            'screen_to_body_ratio' => ['Screen-to-Body Ratio', 'e.g. 85.1%'],
            'screen_protection' => ['Screen Protection', 'e.g. Gorilla Glass'],
            'bezel_less_display' => ['Bezel-less Display', 'e.g. Yes, with punch-hole display'],
            'touch_screen' => ['Touch Screen', 'e.g. Capacitive Touchscreen, Multi-touch'],
            'refresh_rate' => ['Refresh Rate', 'e.g. 90 Hz'],
            'notch' => ['Notch', 'e.g. Punch-hole'],
        ],
        'Primary Camera' => [
            'rear_camera_setup' => ['Camera Setup', 'e.g. Dual'],
            'rear_camera' => ['Resolution', 'e.g. 13 MP (f/2.2) + 0.08 MP (f/3.0)'],
            'rear_autofocus' => ['Autofocus', 'e.g. Yes'],
            'rear_flash' => ['Flash', 'e.g. LED Flash'],
            'rear_image_resolution' => ['Image Resolution', 'e.g. 3264 × 2448 Pixels'],
            'rear_camera_settings' => ['Settings', 'e.g. Exposure compensation, ISO control'],
            'rear_zoom' => ['Zoom', 'e.g. Digital Zoom'],
            'rear_shooting_modes' => ['Shooting Modes', 'e.g. Continuous Shooting, HDR'],
            'rear_aperture' => ['Aperture', 'e.g. f/2.2'],
            'rear_camera_features' => ['Camera Features', 'e.g. Auto Flash, Face detection, Touch to focus'],
            'rear_video_recording' => ['Video Recording', 'e.g. 1920 × 1080'],
            'rear_video_fps' => ['Video FPS', 'e.g. 30 fps'],
        ],
        'Selfie Camera' => [
            'selfie_camera_setup' => ['Camera Setup', 'e.g. Single'],
            'front_camera' => ['Resolution', 'e.g. 5 MP, f/2.2, Wide Angle'],
            'selfie_video_recording' => ['Video Recording', 'e.g. 1280 × 720'],
            'selfie_video_fps' => ['Video FPS', 'e.g. 30 fps'],
            'selfie_aperture' => ['Aperture', 'e.g. f/2.2'],
        ],
        'Design & Protection' => [
            'height' => ['Height', 'e.g. 167.3 mm'],
            'width' => ['Width', 'e.g. 77 mm'],
            'thickness' => ['Thickness', 'e.g. 8.2 mm'],
            'waterproof' => ['Waterproof', 'e.g. Splash proof'],
            'ip_rating' => ['IP Rating', 'e.g. IP64'],
            'ruggedness' => ['Ruggedness', 'e.g. Dust proof'],
        ],
        'Battery & Charging' => [
            'battery_type' => ['Battery Type', 'e.g. Li-ion (Lithium Ion)'],
            'charging' => ['Quick Charging', 'e.g. 15W wired'],
            'battery_placement' => ['Placement', 'e.g. Non-removable'],
            'usb_type_c' => ['USB Type-C', 'e.g. USB Type-C 2.0'],
        ],
        'Memory & Storage' => [
            'internal_storage' => ['Internal Storage', 'e.g. 64 GB'],
            'storage_type' => ['Storage Type', 'e.g. eMMC 5.1'],
            'usb_otg' => ['USB OTG', 'e.g. Yes'],
            'ram' => ['RAM', 'e.g. 4 GB'],
        ],
        'Network & Connectivity' => [
            'network_support' => ['Network', 'e.g. 2G, 3G, 4G'],
            'sim_slot' => ['SIM Slot', 'e.g. Dual SIM, GSM+GSM'],
            'sim_size' => ['SIM Size', 'e.g. SIM1: Nano, SIM2: Nano'],
            'edge' => ['EDGE', 'e.g. Available'],
            'gprs' => ['GPRS', 'e.g. Available'],
            'volte' => ['VoLTE', 'e.g. Yes'],
            'network_speed' => ['Speed', 'e.g. HSPA, LTE'],
            'wlan' => ['WLAN', 'e.g. Wi-Fi 5 (802.11 a/b/g/n/ac) 5GHz'],
            'gps' => ['GPS', 'e.g. Yes with A-GPS, Glonass'],
            'wifi_hotspot' => ['Wi-Fi Hotspot', 'e.g. Yes'],
            'usb' => ['USB', 'e.g. Mass storage device, USB charging'],
        ],
        'Sensors & Security' => [
            'light_sensor' => ['Light Sensor', 'e.g. Light, Proximity, Accelerometer, Compass, Gyroscope'],
            'fingerprint_available' => ['Fingerprint Sensor', 'e.g. Yes'],
            'fingerprint_sensor' => ['Finger Sensor Position', 'e.g. Side-mounted'],
            'face_unlock' => ['Face Unlock', 'e.g. Yes'],
            'other_sensors' => ['Other Sensors', 'e.g. Proximity, Accelerometer, Compass, Gyroscope'],
        ],
        'Multimedia' => [
            'fm_radio' => ['FM Radio', 'e.g. Yes'],
            'loudspeaker' => ['Loudspeaker', 'e.g. Yes'],
            'audio_jack' => ['Audio Jack', 'e.g. 3.5 mm'],
            'video' => ['Video', 'e.g. 1080p@30fps'],
            'document_reader' => ['Document Reader', 'e.g. Yes'],
        ],
        'More' => [
            'features' => ['Features', 'e.g. Accelerometer, proximity'],
        ],
    ];
@endphp

@foreach($mobileFieldGroups as $groupTitle => $fields)
    <div class="mobile-spec-group">
        <h4>{{ $groupTitle }}</h4>
        <div class="product-form-grid product-grid-three">
            @if($groupTitle === 'Battery & Charging')
                <div class="form-group">
                    <label for="battery_capacity">Battery Capacity</label>
                    <input type="text" name="battery_capacity" id="battery_capacity"
                           value="{{ old('battery_capacity', isset($product) ? ($product->battery_capacity ?: ($mobile['battery_capacity'] ?? '')) : ($mobile['battery_capacity'] ?? '')) }}"
                           placeholder="e.g. 5500 mAh">
                </div>

                <div class="form-group">
                    <label for="charging_time">Charging Time</label>
                    <input type="text" name="charging_time" id="charging_time"
                           value="{{ old('charging_time', isset($product) ? $product->charging_time : '') }}"
                           placeholder="e.g. 2 Hours">
                </div>

                <div class="form-group">
                    <label for="power_source">Power Source</label>
                    <input type="text" name="power_source" id="power_source"
                           value="{{ old('power_source', isset($product) ? $product->power_source : '') }}"
                           placeholder="e.g. Rechargeable Battery">
                </div>
            @endif

            @if($groupTitle === 'Network & Connectivity')
                <div class="form-group">
                    <label for="bluetooth_version">Bluetooth Version</label>
                    <input type="text" name="bluetooth_version" id="bluetooth_version"
                           value="{{ old('bluetooth_version', isset($product) ? ($product->bluetooth_version ?: ($mobile['network_bluetooth'] ?? '')) : ($mobile['network_bluetooth'] ?? '')) }}"
                           placeholder="e.g. Bluetooth 5.3">
                </div>
            @endif

            @foreach($fields as $key => [$label, $placeholder])
                <div class="form-group">
                    <label for="mobile_{{ $key }}">{{ $label }}</label>
                    <input
                        type="text"
                        name="mobile_specifications[{{ $key }}]"
                        id="mobile_{{ $key }}"
                        value="{{ $mobile[$key] ?? '' }}"
                        placeholder="{{ $placeholder }}"
                    >
                </div>
            @endforeach
        </div>
    </div>
@endforeach
