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
 * 节点关系
 *
 * @method string getSourceNodeColName() 获取来源字段名
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSourceNodeColName(string $SourceNodeColName) 设置来源字段名
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTargetNodeColName() 获取目标字段名
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTargetNodeColName(string $TargetNodeColName) 设置目标字段名
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRelationType() 获取关系类型
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRelationType(string $RelationType) 设置关系类型
注意：此字段可能返回 null，表示取不到有效值。
 */
class EdgeRelationVO extends AbstractModel
{
    /**
     * @var string 来源字段名
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SourceNodeColName;

    /**
     * @var string 目标字段名
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TargetNodeColName;

    /**
     * @var string 关系类型
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RelationType;

    /**
     * @param string $SourceNodeColName 来源字段名
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TargetNodeColName 目标字段名
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $RelationType 关系类型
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
        if (array_key_exists("SourceNodeColName",$param) and $param["SourceNodeColName"] !== null) {
            $this->SourceNodeColName = $param["SourceNodeColName"];
        }

        if (array_key_exists("TargetNodeColName",$param) and $param["TargetNodeColName"] !== null) {
            $this->TargetNodeColName = $param["TargetNodeColName"];
        }

        if (array_key_exists("RelationType",$param) and $param["RelationType"] !== null) {
            $this->RelationType = $param["RelationType"];
        }
    }
}
