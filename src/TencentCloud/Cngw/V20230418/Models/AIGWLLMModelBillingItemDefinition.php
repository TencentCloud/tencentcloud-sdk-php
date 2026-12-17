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
 * 模型支持的固定计费项定义。
 *
 * @method string getItemCode() 获取固定计费项编码。
 * @method void setItemCode(string $ItemCode) 设置固定计费项编码。
 * @method string getDisplayName() 获取计费项或固定档位的展示说明。
 * @method void setDisplayName(string $DisplayName) 设置计费项或固定档位的展示说明。
 */
class AIGWLLMModelBillingItemDefinition extends AbstractModel
{
    /**
     * @var string 固定计费项编码。
     */
    public $ItemCode;

    /**
     * @var string 计费项或固定档位的展示说明。
     */
    public $DisplayName;

    /**
     * @param string $ItemCode 固定计费项编码。
     * @param string $DisplayName 计费项或固定档位的展示说明。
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
        if (array_key_exists("ItemCode",$param) and $param["ItemCode"] !== null) {
            $this->ItemCode = $param["ItemCode"];
        }

        if (array_key_exists("DisplayName",$param) and $param["DisplayName"] !== null) {
            $this->DisplayName = $param["DisplayName"];
        }
    }
}
