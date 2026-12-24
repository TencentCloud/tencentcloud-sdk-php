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
namespace TencentCloud\Rce\V20201103\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 风险识别RCE入参
 *
 * @method string getIsAuthorized() 获取<p>是否授权：1已授权，否则未授权。 调用风险识别RCE接口服务时，客户需先明确授权。</p>
 * @method void setIsAuthorized(string $IsAuthorized) 设置<p>是否授权：1已授权，否则未授权。 调用风险识别RCE接口服务时，客户需先明确授权。</p>
 * @method string getCryptoType() 获取<p>加密类型：1AES加密</p>
 * @method void setCryptoType(string $CryptoType) 设置<p>加密类型：1AES加密</p>
 * @method string getCryptoContent() 获取<p>加密内容，非空时接口采用加密模式。</p>
 * @method void setCryptoContent(string $CryptoContent) 设置<p>加密内容，非空时接口采用加密模式。</p>
 */
class InputCryptoManageMarketingRisk extends AbstractModel
{
    /**
     * @var string <p>是否授权：1已授权，否则未授权。 调用风险识别RCE接口服务时，客户需先明确授权。</p>
     */
    public $IsAuthorized;

    /**
     * @var string <p>加密类型：1AES加密</p>
     */
    public $CryptoType;

    /**
     * @var string <p>加密内容，非空时接口采用加密模式。</p>
     */
    public $CryptoContent;

    /**
     * @param string $IsAuthorized <p>是否授权：1已授权，否则未授权。 调用风险识别RCE接口服务时，客户需先明确授权。</p>
     * @param string $CryptoType <p>加密类型：1AES加密</p>
     * @param string $CryptoContent <p>加密内容，非空时接口采用加密模式。</p>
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
        if (array_key_exists("IsAuthorized",$param) and $param["IsAuthorized"] !== null) {
            $this->IsAuthorized = $param["IsAuthorized"];
        }

        if (array_key_exists("CryptoType",$param) and $param["CryptoType"] !== null) {
            $this->CryptoType = $param["CryptoType"];
        }

        if (array_key_exists("CryptoContent",$param) and $param["CryptoContent"] !== null) {
            $this->CryptoContent = $param["CryptoContent"];
        }
    }
}
