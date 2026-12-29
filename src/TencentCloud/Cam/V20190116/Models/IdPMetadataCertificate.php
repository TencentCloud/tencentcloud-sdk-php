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
namespace TencentCloud\Cam\V20190116\Models;
use TencentCloud\Common\AbstractModel;

/**
 * SAML身份提供商的 X.509 证书概要信息
 *
 * @method string getFingerprint() 获取<p>证书的 SHA-256 指纹。</p>
 * @method void setFingerprint(string $Fingerprint) 设置<p>证书的 SHA-256 指纹。</p>
 * @method string getNotBefore() 获取<p>证书生效时间，格式为 YYYY-MM-DD HH:mm:ss。</p>
 * @method void setNotBefore(string $NotBefore) 设置<p>证书生效时间，格式为 YYYY-MM-DD HH:mm:ss。</p>
 * @method string getNotAfter() 获取<p>证书过期时间，格式为 YYYY-MM-DD HH:mm:ss。</p>
 * @method void setNotAfter(string $NotAfter) 设置<p>证书过期时间，格式为 YYYY-MM-DD HH:mm:ss。</p>
 */
class IdPMetadataCertificate extends AbstractModel
{
    /**
     * @var string <p>证书的 SHA-256 指纹。</p>
     */
    public $Fingerprint;

    /**
     * @var string <p>证书生效时间，格式为 YYYY-MM-DD HH:mm:ss。</p>
     */
    public $NotBefore;

    /**
     * @var string <p>证书过期时间，格式为 YYYY-MM-DD HH:mm:ss。</p>
     */
    public $NotAfter;

    /**
     * @param string $Fingerprint <p>证书的 SHA-256 指纹。</p>
     * @param string $NotBefore <p>证书生效时间，格式为 YYYY-MM-DD HH:mm:ss。</p>
     * @param string $NotAfter <p>证书过期时间，格式为 YYYY-MM-DD HH:mm:ss。</p>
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
        if (array_key_exists("Fingerprint",$param) and $param["Fingerprint"] !== null) {
            $this->Fingerprint = $param["Fingerprint"];
        }

        if (array_key_exists("NotBefore",$param) and $param["NotBefore"] !== null) {
            $this->NotBefore = $param["NotBefore"];
        }

        if (array_key_exists("NotAfter",$param) and $param["NotAfter"] !== null) {
            $this->NotAfter = $param["NotAfter"];
        }
    }
}
