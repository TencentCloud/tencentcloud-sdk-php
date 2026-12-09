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
namespace TencentCloud\Ciam\V20220331\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Map数据类型
 *
 * @method string getName() 获取<p>键</p>
 * @method void setName(string $Name) 设置<p>键</p>
 * @method string getValue() 获取值
 * @method void setValue(string $Value) 设置值
 * @method string getType() 获取类型
 * @method void setType(string $Type) 设置类型
 */
class MemberMap extends AbstractModel
{
    /**
     * @var string <p>键</p>
     */
    public $Name;

    /**
     * @var string 值
     */
    public $Value;

    /**
     * @var string 类型
     */
    public $Type;

    /**
     * @param string $Name <p>键</p>
     * @param string $Value 值
     * @param string $Type 类型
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
        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("Value",$param) and $param["Value"] !== null) {
            $this->Value = $param["Value"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }
    }
}
