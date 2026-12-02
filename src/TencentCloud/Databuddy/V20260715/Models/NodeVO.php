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
 * 节点
 *
 * @method string getNodeId() 获取节点ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNodeId(string $NodeId) 设置节点ID
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getNodeType() 获取节点类型
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNodeType(string $NodeType) 设置节点类型
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getPosition() 获取节点坐标
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPosition(string $Position) 设置节点坐标
注意：此字段可能返回 null，表示取不到有效值。
 * @method NodeDataVO getNodeData() 获取节点数据
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNodeData(NodeDataVO $NodeData) 设置节点数据
注意：此字段可能返回 null，表示取不到有效值。
 */
class NodeVO extends AbstractModel
{
    /**
     * @var string 节点ID
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NodeId;

    /**
     * @var string 节点类型
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NodeType;

    /**
     * @var string 节点坐标
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Position;

    /**
     * @var NodeDataVO 节点数据
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NodeData;

    /**
     * @param string $NodeId 节点ID
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $NodeType 节点类型
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Position 节点坐标
注意：此字段可能返回 null，表示取不到有效值。
     * @param NodeDataVO $NodeData 节点数据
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
        if (array_key_exists("NodeId",$param) and $param["NodeId"] !== null) {
            $this->NodeId = $param["NodeId"];
        }

        if (array_key_exists("NodeType",$param) and $param["NodeType"] !== null) {
            $this->NodeType = $param["NodeType"];
        }

        if (array_key_exists("Position",$param) and $param["Position"] !== null) {
            $this->Position = $param["Position"];
        }

        if (array_key_exists("NodeData",$param) and $param["NodeData"] !== null) {
            $this->NodeData = new NodeDataVO();
            $this->NodeData->deserialize($param["NodeData"]);
        }
    }
}
