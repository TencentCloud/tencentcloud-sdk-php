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
namespace TencentCloud\Tcb\V20180608\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 同[DeadLetterConfig](https://document.capi.woa.com/document/product/583/17244#DeadLetterConfig)
 *
 * @method string getType() 获取<p>类型（如 cos、cmq）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setType(string $Type) 设置<p>类型（如 cos、cmq）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getName() 获取<p>资源名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setName(string $Name) 设置<p>资源名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getFilterType() 获取<p>过滤类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFilterType(string $FilterType) 设置<p>过滤类型</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class DeadLetterConfig extends AbstractModel
{
    /**
     * @var string <p>类型（如 cos、cmq）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Type;

    /**
     * @var string <p>资源名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Name;

    /**
     * @var string <p>过滤类型</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FilterType;

    /**
     * @param string $Type <p>类型（如 cos、cmq）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Name <p>资源名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $FilterType <p>过滤类型</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Name",$param) and $param["Name"] !== null) {
            $this->Name = $param["Name"];
        }

        if (array_key_exists("FilterType",$param) and $param["FilterType"] !== null) {
            $this->FilterType = $param["FilterType"];
        }
    }
}
