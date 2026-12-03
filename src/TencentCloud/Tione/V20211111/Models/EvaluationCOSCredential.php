<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * COS临时Credential
 *
 * @method string getTempSecretId() 获取临时SecretId
 * @method void setTempSecretId(string $TempSecretId) 设置临时SecretId
 * @method string getTempSecretKey() 获取临时SecretKey
 * @method void setTempSecretKey(string $TempSecretKey) 设置临时SecretKey
 * @method string getToken() 获取临时token
 * @method void setToken(string $Token) 设置临时token
 * @method integer getExpiredTime() 获取有效期时长
 * @method void setExpiredTime(integer $ExpiredTime) 设置有效期时长
 * @method integer getStartTime() 获取有效期开始时间
 * @method void setStartTime(integer $StartTime) 设置有效期开始时间
 * @method string getExpiration() 获取过期时间
 * @method void setExpiration(string $Expiration) 设置过期时间
 */
class EvaluationCOSCredential extends AbstractModel
{
    /**
     * @var string 临时SecretId
     */
    public $TempSecretId;

    /**
     * @var string 临时SecretKey
     */
    public $TempSecretKey;

    /**
     * @var string 临时token
     */
    public $Token;

    /**
     * @var integer 有效期时长
     */
    public $ExpiredTime;

    /**
     * @var integer 有效期开始时间
     */
    public $StartTime;

    /**
     * @var string 过期时间
     */
    public $Expiration;

    /**
     * @param string $TempSecretId 临时SecretId
     * @param string $TempSecretKey 临时SecretKey
     * @param string $Token 临时token
     * @param integer $ExpiredTime 有效期时长
     * @param integer $StartTime 有效期开始时间
     * @param string $Expiration 过期时间
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("TempSecretId",$param) and $param["TempSecretId"] !== null) {
            $this->TempSecretId = $param["TempSecretId"];
        }

        if (array_key_exists("TempSecretKey",$param) and $param["TempSecretKey"] !== null) {
            $this->TempSecretKey = $param["TempSecretKey"];
        }

        if (array_key_exists("Token",$param) and $param["Token"] !== null) {
            $this->Token = $param["Token"];
        }

        if (array_key_exists("ExpiredTime",$param) and $param["ExpiredTime"] !== null) {
            $this->ExpiredTime = $param["ExpiredTime"];
        }

        if (array_key_exists("StartTime",$param) and $param["StartTime"] !== null) {
            $this->StartTime = $param["StartTime"];
        }

        if (array_key_exists("Expiration",$param) and $param["Expiration"] !== null) {
            $this->Expiration = $param["Expiration"];
        }
    }
}
