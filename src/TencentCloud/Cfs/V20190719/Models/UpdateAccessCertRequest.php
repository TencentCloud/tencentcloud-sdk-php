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
namespace TencentCloud\Cfs\V20190719\Models;
use TencentCloud\Common\AbstractModel;

/**
 * UpdateAccessCert请求参数结构体
 *
 * @method string getCertId() 获取<p>访问凭证ID</p>
 * @method void setCertId(string $CertId) 设置<p>访问凭证ID</p>
 * @method string getCertDesc() 获取<p>访问凭证描述</p>
 * @method void setCertDesc(string $CertDesc) 设置<p>访问凭证描述</p>
 */
class UpdateAccessCertRequest extends AbstractModel
{
    /**
     * @var string <p>访问凭证ID</p>
     */
    public $CertId;

    /**
     * @var string <p>访问凭证描述</p>
     */
    public $CertDesc;

    /**
     * @param string $CertId <p>访问凭证ID</p>
     * @param string $CertDesc <p>访问凭证描述</p>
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
        if (array_key_exists("CertId",$param) and $param["CertId"] !== null) {
            $this->CertId = $param["CertId"];
        }

        if (array_key_exists("CertDesc",$param) and $param["CertDesc"] !== null) {
            $this->CertDesc = $param["CertDesc"];
        }
    }
}
