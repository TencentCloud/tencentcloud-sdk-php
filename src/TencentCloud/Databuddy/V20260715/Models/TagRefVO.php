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
 * 标签引用
 *
 * @method string getLabelId() 获取标签ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLabelId(string $LabelId) 设置标签ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLabelValueId() 获取标签值ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLabelValueId(string $LabelValueId) 设置标签值ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLabelName() 获取标签名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLabelName(string $LabelName) 设置标签名称
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLabelValue() 获取标签值
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLabelValue(string $LabelValue) 设置标签值
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getStale() 获取是否已失效
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStale(boolean $Stale) 设置是否已失效
注意：此字段可能返回 null，表示取不到有效值。
 */
class TagRefVO extends AbstractModel
{
    /**
     * @var string 标签ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LabelId;

    /**
     * @var string 标签值ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LabelValueId;

    /**
     * @var string 标签名称
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LabelName;

    /**
     * @var string 标签值
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LabelValue;

    /**
     * @var boolean 是否已失效
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Stale;

    /**
     * @param string $LabelId 标签ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $LabelValueId 标签值ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $LabelName 标签名称
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $LabelValue 标签值
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $Stale 是否已失效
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
        if (array_key_exists("LabelId",$param) and $param["LabelId"] !== null) {
            $this->LabelId = $param["LabelId"];
        }

        if (array_key_exists("LabelValueId",$param) and $param["LabelValueId"] !== null) {
            $this->LabelValueId = $param["LabelValueId"];
        }

        if (array_key_exists("LabelName",$param) and $param["LabelName"] !== null) {
            $this->LabelName = $param["LabelName"];
        }

        if (array_key_exists("LabelValue",$param) and $param["LabelValue"] !== null) {
            $this->LabelValue = $param["LabelValue"];
        }

        if (array_key_exists("Stale",$param) and $param["Stale"] !== null) {
            $this->Stale = $param["Stale"];
        }
    }
}
