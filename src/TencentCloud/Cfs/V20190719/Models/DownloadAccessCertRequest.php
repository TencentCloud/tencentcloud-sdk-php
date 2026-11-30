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
 * DownloadAccessCert请求参数结构体
 *
 * @method string getCertId() 获取<p>访问凭证ID</p>
 * @method void setCertId(string $CertId) 设置<p>访问凭证ID</p>
 * @method string getAccessMode() 获取<p>凭证读写类型。其中，通用凭证控制仅支持下载读写凭证，配置 RO 下载将不生效，文件后缀为.pem；Turbo凭证支持下载读写凭证、只读凭证，文件后缀.key。</p><p>枚举值：</p><ul><li>RO： 只读凭证，仅Turbo系列文件系统支持，通用系列文件凭证配置后不生效。</li><li>RW： 读写凭证。</li></ul><p>默认值：RW</p>
 * @method void setAccessMode(string $AccessMode) 设置<p>凭证读写类型。其中，通用凭证控制仅支持下载读写凭证，配置 RO 下载将不生效，文件后缀为.pem；Turbo凭证支持下载读写凭证、只读凭证，文件后缀.key。</p><p>枚举值：</p><ul><li>RO： 只读凭证，仅Turbo系列文件系统支持，通用系列文件凭证配置后不生效。</li><li>RW： 读写凭证。</li></ul><p>默认值：RW</p>
 */
class DownloadAccessCertRequest extends AbstractModel
{
    /**
     * @var string <p>访问凭证ID</p>
     */
    public $CertId;

    /**
     * @var string <p>凭证读写类型。其中，通用凭证控制仅支持下载读写凭证，配置 RO 下载将不生效，文件后缀为.pem；Turbo凭证支持下载读写凭证、只读凭证，文件后缀.key。</p><p>枚举值：</p><ul><li>RO： 只读凭证，仅Turbo系列文件系统支持，通用系列文件凭证配置后不生效。</li><li>RW： 读写凭证。</li></ul><p>默认值：RW</p>
     */
    public $AccessMode;

    /**
     * @param string $CertId <p>访问凭证ID</p>
     * @param string $AccessMode <p>凭证读写类型。其中，通用凭证控制仅支持下载读写凭证，配置 RO 下载将不生效，文件后缀为.pem；Turbo凭证支持下载读写凭证、只读凭证，文件后缀.key。</p><p>枚举值：</p><ul><li>RO： 只读凭证，仅Turbo系列文件系统支持，通用系列文件凭证配置后不生效。</li><li>RW： 读写凭证。</li></ul><p>默认值：RW</p>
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

        if (array_key_exists("AccessMode",$param) and $param["AccessMode"] !== null) {
            $this->AccessMode = $param["AccessMode"];
        }
    }
}
