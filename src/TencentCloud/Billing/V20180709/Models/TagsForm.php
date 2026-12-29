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
namespace TencentCloud\Billing\V20180709\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 预算管理自定义费用范围，tag 参数
 *
 * @method string getTagKey() 获取<p>分账标签键</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTagKey(string $TagKey) 设置<p>分账标签键</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getTagValue() 获取<p>分账标签值列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTagValue(array $TagValue) 设置<p>分账标签值列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class TagsForm extends AbstractModel
{
    /**
     * @var string <p>分账标签键</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TagKey;

    /**
     * @var array <p>分账标签值列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TagValue;

    /**
     * @param string $TagKey <p>分账标签键</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $TagValue <p>分账标签值列表</p>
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
        if (array_key_exists("TagKey",$param) and $param["TagKey"] !== null) {
            $this->TagKey = $param["TagKey"];
        }

        if (array_key_exists("TagValue",$param) and $param["TagValue"] !== null) {
            $this->TagValue = $param["TagValue"];
        }
    }
}
