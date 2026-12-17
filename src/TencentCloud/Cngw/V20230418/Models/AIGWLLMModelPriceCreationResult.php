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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * AI网关创建模型服务单价响应结果
 *
 * @method boolean getSuccess() 获取<p>创建模型单价配置是否成功</p><p>枚举值：</p><ul><li>true： 创建成功</li><li>false： 创建失败</li></ul>
 * @method void setSuccess(boolean $Success) 设置<p>创建模型单价配置是否成功</p><p>枚举值：</p><ul><li>true： 创建成功</li><li>false： 创建失败</li></ul>
 * @method string getModelPriceId() 获取<p>模型单价Id</p>
 * @method void setModelPriceId(string $ModelPriceId) 设置<p>模型单价Id</p>
 */
class AIGWLLMModelPriceCreationResult extends AbstractModel
{
    /**
     * @var boolean <p>创建模型单价配置是否成功</p><p>枚举值：</p><ul><li>true： 创建成功</li><li>false： 创建失败</li></ul>
     */
    public $Success;

    /**
     * @var string <p>模型单价Id</p>
     */
    public $ModelPriceId;

    /**
     * @param boolean $Success <p>创建模型单价配置是否成功</p><p>枚举值：</p><ul><li>true： 创建成功</li><li>false： 创建失败</li></ul>
     * @param string $ModelPriceId <p>模型单价Id</p>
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
        if (array_key_exists("Success",$param) and $param["Success"] !== null) {
            $this->Success = $param["Success"];
        }

        if (array_key_exists("ModelPriceId",$param) and $param["ModelPriceId"] !== null) {
            $this->ModelPriceId = $param["ModelPriceId"];
        }
    }
}
