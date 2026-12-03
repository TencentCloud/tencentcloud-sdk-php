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
 * 指标
 *
 * @method string getName() 获取<p>指标名</p>
 * @method void setName(string $Name) 设置<p>指标名</p>
 * @method float getValue() 获取<p>指标值</p>
 * @method void setValue(float $Value) 设置<p>指标值</p>
 * @method boolean getIsInvalid() 获取<p>值是否无效</p>
 * @method void setIsInvalid(boolean $IsInvalid) 设置<p>值是否无效</p>
 * @method string getUnit() 获取<p>单位</p>
 * @method void setUnit(string $Unit) 设置<p>单位</p>
 */
class JudgedMetric extends AbstractModel
{
    /**
     * @var string <p>指标名</p>
     */
    public $Name;

    /**
     * @var float <p>指标值</p>
     */
    public $Value;

    /**
     * @var boolean <p>值是否无效</p>
     */
    public $IsInvalid;

    /**
     * @var string <p>单位</p>
     */
    public $Unit;

    /**
     * @param string $Name <p>指标名</p>
     * @param float $Value <p>指标值</p>
     * @param boolean $IsInvalid <p>值是否无效</p>
     * @param string $Unit <p>单位</p>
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

        if (array_key_exists("IsInvalid",$param) and $param["IsInvalid"] !== null) {
            $this->IsInvalid = $param["IsInvalid"];
        }

        if (array_key_exists("Unit",$param) and $param["Unit"] !== null) {
            $this->Unit = $param["Unit"];
        }
    }
}
