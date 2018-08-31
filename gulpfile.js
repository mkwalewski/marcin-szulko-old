var gulp = require('gulp');
var concat = require('gulp-concat');
var uglify = require('gulp-uglify');
var minify = require('gulp-csso');

gulp.task('build-css', function(){
    gulp.src([
        'public_html/front/css/bootstrap.min.css',
        'public_html/front/css/font-awesome.css',
        'public_html/front/css/medical-icons.css',
        'public_html/front/css/vendors.css',
        'public_html/front/css/style.css',
        'public_html/front/css/components.css'
    ])
        .pipe(concat('all.min.css'))
        .pipe(minify({restructure: false, debug: false}))
        .pipe(gulp.dest('public_html/front/css'));

    gulp.src([
        'public_html/front/slider-revolution/css/settings.css',
        'public_html/front/slider-revolution/css/layers.css',
        'public_html/front/slider-revolution/css/navigation.css'
    ])
        .pipe(concat('slider.min.css'))
        .pipe(minify({restructure: false, debug: false}))
        .pipe(gulp.dest('public_html/front/slider-revolution/css'));
});

gulp.task('build-js', function(){
    gulp.src([
        'public_html/front/js/jquery.min.js',
        'public_html/front/js/bootstrap.min.js',
        'public_html/front/js/owl.carousel.min.js',
        //'public_html/front/js/bootstrap-select.min.js',
        //'public_html/front/js/jquery-ui.min.js',
        'public_html/front/js/custom.js',
        'public_html/front/js/script.js',
    ])
        .pipe(concat('all.min.js'))
        .pipe(uglify())
        .pipe(gulp.dest('public_html/front/js'));

    gulp.src([
        'public_html/front/slider-revolution/js/jquery.themepunch.tools.min.js',
        'public_html/front/slider-revolution/js/jquery.themepunch.revolution.min.js',
    ])
        .pipe(concat('slider.min.js'))
        .pipe(uglify())
        .pipe(gulp.dest('public_html/front/slider-revolution/js'));

    gulp.src([
        'public_html/front/slider-revolution/js/jquery.themepunch.tools.min.js',
        'public_html/front/slider-revolution/js/jquery.themepunch.revolution.min.js',
        'public_html/front/slider-revolution/js/extensions/revolution.extension.parallax.min.js',
        'public_html/front/slider-revolution/js/extensions/revolution.extension.video.min.js',
        'public_html/front/slider-revolution/js/extensions/revolution.extension.slideanims.min.js',
        'public_html/front/slider-revolution/js/extensions/revolution.extension.navigation.min.js',
        'public_html/front/slider-revolution/js/extensions/revolution.extension.layeranimation.min.js',
    ])
        .pipe(concat('slider.loc.min.js'))
        .pipe(uglify())
        .pipe(gulp.dest('public_html/front/slider-revolution/js'));
});

gulp.task('watch',function(){
    //gulp.watch('public_html/css/*.css', ['build-css']);
    //gulp.watch('public_html/js/*.js', ['build-js']);
});

gulp.task('default', ['build-css', 'build-js']);