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
 * 节点连接
 *
 * @method string getEdgeId() 获取连接ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEdgeId(string $EdgeId) 设置连接ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSourceNodeId() 获取来源节点ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSourceNodeId(string $SourceNodeId) 设置来源节点ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSourceHandle() 获取来源handle
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSourceHandle(string $SourceHandle) 设置来源handle
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTargetNodeId() 获取目标节点ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTargetNodeId(string $TargetNodeId) 设置目标节点ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTargetHandle() 获取目标handle
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTargetHandle(string $TargetHandle) 设置目标handle
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getEdgeRelationList() 获取关系列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEdgeRelationList(array $EdgeRelationList) 设置关系列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getEdgeType() 获取连接类型
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEdgeType(string $EdgeType) 设置连接类型
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getJoinName() 获取join别名（YAML模型中joins[].name物化到edge的值；本体关系join_ref.name按此引用。非YAML创建或未命名时为空串）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setJoinName(string $JoinName) 设置join别名（YAML模型中joins[].name物化到edge的值；本体关系join_ref.name按此引用。非YAML创建或未命名时为空串）
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getJoinDescription() 获取join描述（YAML模型中joins[].description物化到edge的值，可为空串）
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setJoinDescription(string $JoinDescription) 设置join描述（YAML模型中joins[].description物化到edge的值，可为空串）
注意：此字段可能返回 null，表示取不到有效值。
 */
class EdgeVO extends AbstractModel
{
    /**
     * @var string 连接ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EdgeId;

    /**
     * @var string 来源节点ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SourceNodeId;

    /**
     * @var string 来源handle
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SourceHandle;

    /**
     * @var string 目标节点ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TargetNodeId;

    /**
     * @var string 目标handle
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TargetHandle;

    /**
     * @var array 关系列表
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EdgeRelationList;

    /**
     * @var string 连接类型
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EdgeType;

    /**
     * @var string join别名（YAML模型中joins[].name物化到edge的值；本体关系join_ref.name按此引用。非YAML创建或未命名时为空串）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $JoinName;

    /**
     * @var string join描述（YAML模型中joins[].description物化到edge的值，可为空串）
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $JoinDescription;

    /**
     * @param string $EdgeId 连接ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SourceNodeId 来源节点ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SourceHandle 来源handle
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TargetNodeId 目标节点ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TargetHandle 目标handle
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $EdgeRelationList 关系列表
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $EdgeType 连接类型
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $JoinName join别名（YAML模型中joins[].name物化到edge的值；本体关系join_ref.name按此引用。非YAML创建或未命名时为空串）
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $JoinDescription join描述（YAML模型中joins[].description物化到edge的值，可为空串）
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
        if (array_key_exists("EdgeId",$param) and $param["EdgeId"] !== null) {
            $this->EdgeId = $param["EdgeId"];
        }

        if (array_key_exists("SourceNodeId",$param) and $param["SourceNodeId"] !== null) {
            $this->SourceNodeId = $param["SourceNodeId"];
        }

        if (array_key_exists("SourceHandle",$param) and $param["SourceHandle"] !== null) {
            $this->SourceHandle = $param["SourceHandle"];
        }

        if (array_key_exists("TargetNodeId",$param) and $param["TargetNodeId"] !== null) {
            $this->TargetNodeId = $param["TargetNodeId"];
        }

        if (array_key_exists("TargetHandle",$param) and $param["TargetHandle"] !== null) {
            $this->TargetHandle = $param["TargetHandle"];
        }

        if (array_key_exists("EdgeRelationList",$param) and $param["EdgeRelationList"] !== null) {
            $this->EdgeRelationList = [];
            foreach ($param["EdgeRelationList"] as $key => $value){
                $obj = new EdgeRelationVO();
                $obj->deserialize($value);
                array_push($this->EdgeRelationList, $obj);
            }
        }

        if (array_key_exists("EdgeType",$param) and $param["EdgeType"] !== null) {
            $this->EdgeType = $param["EdgeType"];
        }

        if (array_key_exists("JoinName",$param) and $param["JoinName"] !== null) {
            $this->JoinName = $param["JoinName"];
        }

        if (array_key_exists("JoinDescription",$param) and $param["JoinDescription"] !== null) {
            $this->JoinDescription = $param["JoinDescription"];
        }
    }
}
