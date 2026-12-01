<?php (defined('BASEPATH')) or exit('No direct script access allowed');

/** load the CI class for Modular Extensions **/
require dirname(__FILE__) . '/Base.php';

/**
 * Modular Extensions - HMVC
 *
 * Adapted from the CodeIgniter Core Classes
 * @link    http://codeigniter.com
 *
 * Description:
 * This library replaces the CodeIgniter Controller class
 * and adds features allowing use of modules and the HMVC design pattern.
 *
 * Install this file as application/third_party/MX/Controller.php
 *
 * @copyright   Copyright (c) 2015 Wiredesignz
 * @version     5.5
 * 
 * Permission is hereby granted, free of charge, to any person obtaining a copy
 * of this software and associated documentation files (the "Software"), to deal
 * in the Software without restriction, including without limitation the rights
 * to use, copy, modify, merge, publish, distribute, sublicense, and/or sell
 * copies of the Software, and to permit persons to whom the Software is
 * furnished to do so, subject to the following conditions:
 * 
 * The above copyright notice and this permission notice shall be included in
 * all copies or substantial portions of the Software.
 * 
 * THE SOFTWARE IS PROVIDED "AS IS", WITHOUT WARRANTY OF ANY KIND, EXPRESS OR
 * IMPLIED, INCLUDING BUT NOT LIMITED TO THE WARRANTIES OF MERCHANTABILITY,
 * FITNESS FOR A PARTICULAR PURPOSE AND NONINFRINGEMENT. IN NO EVENT SHALL THE
 * AUTHORS OR COPYRIGHT HOLDERS BE LIABLE FOR ANY CLAIM, DAMAGES OR OTHER
 * LIABILITY, WHETHER IN AN ACTION OF CONTRACT, TORT OR OTHERWISE, ARISING FROM,
 * OUT OF OR IN CONNECTION WITH THE SOFTWARE OR THE USE OR OTHER DEALINGS IN
 * THE SOFTWARE.
 **/
class MX_Controller
{
    public $autoload = array();
    public $comp;
    public $data;
    public function __construct()
    {
        $class = str_replace(CI::$APP->config->item('controller_suffix'), '', get_class($this));
        log_message('debug', $class . " MX_Controller Initialized");
        Modules::$registry[strtolower($class)] = $this;

        /* copy a loader instance and initialize */
        $this->load = clone load_class('Loader');
        $this->load->initialize($this);

        $this->comp['phone'] = '+91 9734943443';
        $this->comp['phonehtml'] = 'tel:+919734943443';
        $this->comp['phone1'] = '+91 7033343290';
        $this->comp['phonehtml1'] = 'tel:+917033343290';
        $this->comp['supportmail'] = 'support@movemantrapackers.com';
        $this->comp['replyToMail'] = 'movemantrapackers@gmail.com';
        $this->comp['mail'] = 'support@movemantrapackers.com';    
        $this->comp['mailhtml'] = "mailto:support@movemantrapackers.com";
        $this->comp['company3'] = 'MoveMantra Packers & Movers';
        $this->comp['companydomain'] = 'movemantrapackers.com';

        $this->comp['facebookhtml'] = "https://www.facebook.com/profile.php?id=61594372434240";
        $this->comp['youtubehtml'] = "https://www.youtube.com/@MoveMantraPackersAndMovers";
        $this->comp['instagramhtml'] = "https://www.instagram.com/movemantrapackers/";
        $this->comp['twitterhtml'] = "https://x.com/MoveMantra";
        $this->comp['linkedinhtml'] = "https://www.linkedin.com/company/movemantra-packers-movers/home/";
        $this->comp['whatsapphtml'] = "https://wa.me/919734943443";
        $this->comp['whatsapphtml1'] = "https://wa.me/917033343290";

        $this->comp['address'] = "Khalai Bhaktari, Near Sankatmochan Baljee Mandir, Matigara, PIN-734010, Dist. Darjeeling.";
        $this->comp['address1'] = "Khalai Bhaktari, Near Sankatmochan Baljee Mandi";
        $this->comp['address2'] = "Matigara";
        $this->comp['addressRegion'] = "Siliguri";
        $this->comp['postalCode'] = "734010";
        $this->comp['companystate'] = "West Bengal";
        $this->comp['themeColor'] = "#0284C7";

        $this->comp['experience'] = "10+";
        $this->comp['startYear'] = "2016";

        $this->comp['happyClients'] = "25K+";
        $this->comp['yearsExperience'] = "10+";
        $this->comp['secureShifting'] = "100%";
        $this->comp['statesCovered'] = "20+";
        $this->comp['citiesCovered'] = "500+";
        $this->comp['proMovers'] = "200+";
        $this->comp['satisfactionRate'] = "99%";

        $this->comp['sku'] = "PM28957";
        $this->comp['mpn'] = "SPM28957";
        // Review
        $this->comp['ratingValue'] = "4.9";
        $this->comp['ratingCount'] = "1600";
        $this->comp['datePublished'] = "15 May, 2026";
        $this->comp['reviewBody'] = "Best Packing And Moving Company in India.";
        $this->comp['reviewperson'] = "Arshad Ali";

        /* autoload module items */
        $this->load->_autoloader($this->autoload);
    }

    public function __get($class)
    {
        return CI::$APP->$class;
    }
}
