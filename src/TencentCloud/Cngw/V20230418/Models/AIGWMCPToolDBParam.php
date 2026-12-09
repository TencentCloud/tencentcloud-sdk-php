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
 * AI网关数据库 MCP 工具执行参数
 *
 * @method string getName() 获取<p>参数名</p>
 * @method void setName(string $Name) 设置<p>参数名</p>
 * @method string getType() 获取<p>参数数据类型</p>
 * @method void setType(string $Type) 设置<p>参数数据类型</p>
 * @method string getSlot() 获取<p>参数槽位类型</p>
 * @method void setSlot(string $Slot) 设置<p>参数槽位类型</p>
 * @method integer getOrdinal() 获取<p>占位符顺序</p>
 * @method void setOrdinal(integer $Ordinal) 设置<p>占位符顺序</p>
 * @method integer getDefault() 获取<p>limit 槽位的默认值</p>
 * @method void setDefault(integer $Default) 设置<p>limit 槽位的默认值</p>
 */
class AIGWMCPToolDBParam extends AbstractModel
{
    /**
     * @var string <p>参数名</p>
     */
    public $Name;

    /**
     * @var string <p>参数数据类型</p>
     */
    public $Type;

    /**
     * @var string <p>参数槽位类型</p>
     */
    public $Slot;

    /**
     * @var integer <p>占位符顺序</p>
     */
    public $Ordinal;

    /**
     * @var integer <p>limit 槽位的默认值</p>
     */
    public $Default;

    /**
     * @param string $Name <p>参数名</p>
     * @param string $Type <p>参数数据类型</p>
     * @param string $Slot <p>参数槽位类型</p>
     * @param integer $Ordinal <p>占位符顺序</p>
     * @param integer $Default <p>limit 槽位的默认值</p>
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

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Slot",$param) and $param["Slot"] !== null) {
            $this->Slot = $param["Slot"];
        }

        if (array_key_exists("Ordinal",$param) and $param["Ordinal"] !== null) {
            $this->Ordinal = $param["Ordinal"];
        }

        if (array_key_exists("Default",$param) and $param["Default"] !== null) {
            $this->Default = $param["Default"];
        }
    }
}
