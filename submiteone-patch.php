--- a/submitone.php
+++ b/submitone.php
@@ -606,6 +606,12 @@ if ( $stage == "PCSA" ) {
         ,"meniscus_range"    => "meniscus_range"
         ,"meniscus_points"   => "meniscus_points"
         ,"custom_grid_guid"  => "_special_handling_"
+        ,"primary_fit"           => "primary_fit"
+        ,"primary_range"         => "primary_range"
+        ,"primary_variations"    => "primary_variations"
+        ,"secondary_fit"         => "secondary_fit"
+        ,"secondary_range"       => "secondary_range"
+        ,"secondary_variations"  => "secondary_variations"
         ];
 
     $defaults_2dsa = [
@@ -631,7 +637,13 @@ if ( $stage == "PCSA" ) {
         "time_grid"          =>  "1",
         "cluster"            =>  "${host_name}:${cluster}:${queue}",
         "TIGRE"              =>  "Submit",
-        "uniform_grid"       =>  "6" # current default in 2DSA-CG_1.php
+        "uniform_grid"       =>  "6", # current default in 2DSA-CG_1.php
+        "primary_fit"           =>  "0",
+        "primary_range"         =>  "0.03",
+        "primary_variations"    =>  "11",
+        "secondary_fit"         =>  "0",
+        "secondary_range"       =>  "0.03",
+        "secondary_variations"  =>  "11"
         ];    
 
 
@@ -691,6 +703,32 @@ if ( $stage == "PCSA" ) {
         error( "internal error: no special handling code for attribute '$k'" );
     }
 
+    # primary/secondary fit parameters (2DSA_1.php fit_primary()/fit_secondary())
+    # fit type values: 0 none, 1 meniscus, 2 bottom, 3 angle, 4 band volume, 5 sigma, 6 delta, 7 vbar
+    # analysis profiles only carry fit_mb_select/meniscus_*, so derive them unless given explicitly
+    if ( !isset( $all_attributes->primary_fit ) && !isset( $all_attributes->secondary_fit ) ) {
+        $fmb_select = intval( $_REQUEST[ 'fit_mb_select' ] );
+        $fmb_points = intval( $_REQUEST[ 'meniscus_points' ] );
+        $fmb_range  = $_REQUEST[ 'meniscus_range' ];
+        $fit_types  = [];
+        if ( $fmb_points > 1 ) {
+            if ( $fmb_select & 1 ) {
+                $fit_types[] = "1";
+            }
+            if ( $fmb_select & 2 ) {
+                $fit_types[] = "2";
+            }
+        }
+        $_REQUEST[ 'primary_fit'          ] = isset( $fit_types[ 0 ] ) ? $fit_types[ 0 ] : "0";
+        $_REQUEST[ 'primary_range'        ] = isset( $fit_types[ 0 ] ) ? $fmb_range : "0";
+        $_REQUEST[ 'primary_variations'   ] = isset( $fit_types[ 0 ] ) ? strval( $fmb_points ) : "1";
+        $_REQUEST[ 'secondary_fit'        ] = isset( $fit_types[ 1 ] ) ? $fit_types[ 1 ] : "0";
+        $_REQUEST[ 'secondary_range'      ] = isset( $fit_types[ 1 ] ) ? $fmb_range : "0";
+        $_REQUEST[ 'secondary_variations' ] = isset( $fit_types[ 1 ] ) ? strval( $fmb_points ) : "1";
+    }
+    write_logl( "fit parameters: primary " . $_REQUEST[ 'primary_fit' ] . " range " . $_REQUEST[ 'primary_range' ] . " points " . $_REQUEST[ 'primary_variations' ]
+                . " secondary " . $_REQUEST[ 'secondary_fit' ] . " range " . $_REQUEST[ 'secondary_range' ] . " points " . $_REQUEST[ 'secondary_variations' ], 1 );
+
     $_POST = $_REQUEST;
 
     if ( $use_custom_grid ) {
