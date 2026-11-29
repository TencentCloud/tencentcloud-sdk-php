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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 资产级标签打标项（BatchAttachAssetTag 接口 Tags 列表的元素）
 *
 * @method integer getTagId() 获取<p>标签ID（必填）；来源：ListTags 返回的 Items[].TagId；Type=2（自定义标签）且 CreateCustomTag=true 时可传 0，服务端按 TagName 自动创建</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTagId(integer $TagId) 设置<p>标签ID（必填）；来源：ListTags 返回的 Items[].TagId；Type=2（自定义标签）且 CreateCustomTag=true 时可传 0，服务端按 TagName 自动创建</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTagName() 获取<p>标签名称；Type=2 且 CreateCustomTag=true 时必填，服务端按名称 findOrCreate；其他类型可选，仅用于日志/展示</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTagName(string $TagName) 设置<p>标签名称；Type=2 且 CreateCustomTag=true 时必填，服务端按名称 findOrCreate；其他类型可选，仅用于日志/展示</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTagValueId() 获取<p>标签值ID；来源：ListTags 返回的 Items[].TagValues[].TagValueId；Type=1 必须已存在；Type=2 可传 0（按 TagValue 自动创建，每次只创建一个）；Type=3 可为 0；Type=4 传 0</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTagValueId(integer $TagValueId) 设置<p>标签值ID；来源：ListTags 返回的 Items[].TagValues[].TagValueId；Type=1 必须已存在；Type=2 可传 0（按 TagValue 自动创建，每次只创建一个）；Type=3 可为 0；Type=4 传 0</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTagValue() 获取<p>标签值内容；Type=1 必须已存在；Type=2 非空时自动创建对应标签值；Type=3 可为空；Type=4 留空</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTagValue(string $TagValue) 设置<p>标签值内容；Type=1 必须已存在；Type=2 非空时自动创建对应标签值；Type=3 可为空；Type=4 留空</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getType() 获取<p>标签类型（必填）；枚举值：1-治理标签（标签和标签值必须已存在），2-自定义标签（CreateCustomTag=true 时自动创建），3-属性标签（只校验标签存在），4-脱敏标签（只校验标签存在，无标签值）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setType(integer $Type) 设置<p>标签类型（必填）；枚举值：1-治理标签（标签和标签值必须已存在），2-自定义标签（CreateCustomTag=true 时自动创建），3-属性标签（只校验标签存在），4-脱敏标签（只校验标签存在，无标签值）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getCreateCustomTag() 获取<p>是否自动创建自定义标签（仅 Type=2 有效）；true=TagName 不存在时自动创建，TagValue 非空时自动创建标签值；false=不自动创建，TagId 必须已存在</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCreateCustomTag(boolean $CreateCustomTag) 设置<p>是否自动创建自定义标签（仅 Type=2 有效）；true=TagName 不存在时自动创建，TagValue 非空时自动创建标签值；false=不自动创建，TagId 必须已存在</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class AttachTagInfo extends AbstractModel
{
    /**
     * @var integer <p>标签ID（必填）；来源：ListTags 返回的 Items[].TagId；Type=2（自定义标签）且 CreateCustomTag=true 时可传 0，服务端按 TagName 自动创建</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TagId;

    /**
     * @var string <p>标签名称；Type=2 且 CreateCustomTag=true 时必填，服务端按名称 findOrCreate；其他类型可选，仅用于日志/展示</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TagName;

    /**
     * @var integer <p>标签值ID；来源：ListTags 返回的 Items[].TagValues[].TagValueId；Type=1 必须已存在；Type=2 可传 0（按 TagValue 自动创建，每次只创建一个）；Type=3 可为 0；Type=4 传 0</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TagValueId;

    /**
     * @var string <p>标签值内容；Type=1 必须已存在；Type=2 非空时自动创建对应标签值；Type=3 可为空；Type=4 留空</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TagValue;

    /**
     * @var integer <p>标签类型（必填）；枚举值：1-治理标签（标签和标签值必须已存在），2-自定义标签（CreateCustomTag=true 时自动创建），3-属性标签（只校验标签存在），4-脱敏标签（只校验标签存在，无标签值）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Type;

    /**
     * @var boolean <p>是否自动创建自定义标签（仅 Type=2 有效）；true=TagName 不存在时自动创建，TagValue 非空时自动创建标签值；false=不自动创建，TagId 必须已存在</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CreateCustomTag;

    /**
     * @param integer $TagId <p>标签ID（必填）；来源：ListTags 返回的 Items[].TagId；Type=2（自定义标签）且 CreateCustomTag=true 时可传 0，服务端按 TagName 自动创建</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TagName <p>标签名称；Type=2 且 CreateCustomTag=true 时必填，服务端按名称 findOrCreate；其他类型可选，仅用于日志/展示</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TagValueId <p>标签值ID；来源：ListTags 返回的 Items[].TagValues[].TagValueId；Type=1 必须已存在；Type=2 可传 0（按 TagValue 自动创建，每次只创建一个）；Type=3 可为 0；Type=4 传 0</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TagValue <p>标签值内容；Type=1 必须已存在；Type=2 非空时自动创建对应标签值；Type=3 可为空；Type=4 留空</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Type <p>标签类型（必填）；枚举值：1-治理标签（标签和标签值必须已存在），2-自定义标签（CreateCustomTag=true 时自动创建），3-属性标签（只校验标签存在），4-脱敏标签（只校验标签存在，无标签值）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $CreateCustomTag <p>是否自动创建自定义标签（仅 Type=2 有效）；true=TagName 不存在时自动创建，TagValue 非空时自动创建标签值；false=不自动创建，TagId 必须已存在</p>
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
        if (array_key_exists("TagId",$param) and $param["TagId"] !== null) {
            $this->TagId = $param["TagId"];
        }

        if (array_key_exists("TagName",$param) and $param["TagName"] !== null) {
            $this->TagName = $param["TagName"];
        }

        if (array_key_exists("TagValueId",$param) and $param["TagValueId"] !== null) {
            $this->TagValueId = $param["TagValueId"];
        }

        if (array_key_exists("TagValue",$param) and $param["TagValue"] !== null) {
            $this->TagValue = $param["TagValue"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("CreateCustomTag",$param) and $param["CreateCustomTag"] !== null) {
            $this->CreateCustomTag = $param["CreateCustomTag"];
        }
    }
}
