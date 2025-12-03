<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */
namespace App\Helpers;
/**
 * Description of AesCipher
 *
 * @author mwbadar
 */
class AesCipher
{
    
    private static $key = "d12m4w6c89arcwew";
    private static $iv =  "abcdef9876543210";
    
    private static function fixKey($key)
    {

        if (strlen($key) < 16)
        {
            //0 pad to len 16
            return str_pad("$key", 16, "0");
        }

        if (strlen($key) > 16)
        {
            //truncate to 16 bytes
            return substr($str, 0, 16);
        }
        return $key;
    }

    /**
     * Encrypt data using AES Cipher (CBC) with 128 bit key
     * 
     * @param type $key - key to use should be 16 bytes long (128 bits)
     * @param type $iv - initialization vector
     * @param type $data - data to encrypt
     * @return encrypted data in base64 encoding with iv attached at end after a :
     */
    public static function encrypt($data)
    {
        $encodedEncryptedData = base64_encode(openssl_encrypt($data, "aes-128-cbc", AesCipher::fixKey(AesCipher::$key), OPENSSL_RAW_DATA, AesCipher::$iv));
        $encodedIV = base64_encode(AesCipher::$iv);
        $encryptedPayload = $encodedEncryptedData . ":" . $encodedIV;
        return $encryptedPayload;
    }
    
    public static function decrypt($data)
    {
        list($encMsg, $vi) = explode(":", $data);
        
        $vi = base64_decode($vi);
        $encMsg = base64_decode($encMsg);
        return openssl_decrypt($encMsg, "aes-128-cbc", AesCipher::fixKey(AesCipher::$key), OPENSSL_RAW_DATA, $vi);
    }

}
