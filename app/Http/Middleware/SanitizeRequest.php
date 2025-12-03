<?php

namespace App\Http\Middleware;

use Closure;

class SanitizeRequest
{
    private $_request = null;
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
	$this->_request = $request;
	$inputParams = $request->all();
	
	//print_r($inputParams);
	$data = $this->array_sanitize($inputParams);
	//print_r($data);exit;
	//print_r($this->_request->merge($data));exit;
        return $next($this->_request->merge($data));
    }
    
    private function array_sanitize($data = array()) {
        if (!is_array($data) || !count($data)) {
                return array();
        }
        foreach ($data as $k => $v) {
            if (!is_array($v) && !is_object($v)) {
                $data[$k] = htmlspecialchars(strip_tags(trim($v)));
            }
            if (is_array($v)) {
                $data[$k] = $this->{__FUNCTION__}($v);
            }
        }
        return $data;
    }
}
