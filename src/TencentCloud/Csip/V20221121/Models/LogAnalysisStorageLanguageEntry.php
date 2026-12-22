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
namespace TencentCloud\Csip\V20221121\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 产品日志存储语言配置条目
 *
 * @method string getProduct() 获取<p>产品编码</p>
 * @method void setProduct(string $Product) 设置<p>产品编码</p>
 * @method string getLanguage() 获取<p>日志保存的语言 zh/en</p>
 * @method void setLanguage(string $Language) 设置<p>日志保存的语言 zh/en</p>
 * @method integer getAppId() 获取<p>成员AppId</p>
 * @method void setAppId(integer $AppId) 设置<p>成员AppId</p>
 */
class LogAnalysisStorageLanguageEntry extends AbstractModel
{
    /**
     * @var string <p>产品编码</p>
     */
    public $Product;

    /**
     * @var string <p>日志保存的语言 zh/en</p>
     */
    public $Language;

    /**
     * @var integer <p>成员AppId</p>
     */
    public $AppId;

    /**
     * @param string $Product <p>产品编码</p>
     * @param string $Language <p>日志保存的语言 zh/en</p>
     * @param integer $AppId <p>成员AppId</p>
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
        if (array_key_exists("Product",$param) and $param["Product"] !== null) {
            $this->Product = $param["Product"];
        }

        if (array_key_exists("Language",$param) and $param["Language"] !== null) {
            $this->Language = $param["Language"];
        }

        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }
    }
}
