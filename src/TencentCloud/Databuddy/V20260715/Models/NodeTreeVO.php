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
 * 节点树
 *
 * @method array getNodeList() 获取节点列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNodeList(array $NodeList) 设置节点列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getEdgeList() 获取连接列表
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEdgeList(array $EdgeList) 设置连接列表
注意：此字段可能返回 null，表示取不到有效值。
 */
class NodeTreeVO extends AbstractModel
{
    /**
     * @var array 节点列表
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NodeList;

    /**
     * @var array 连接列表
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EdgeList;

    /**
     * @param array $NodeList 节点列表
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $EdgeList 连接列表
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
        if (array_key_exists("NodeList",$param) and $param["NodeList"] !== null) {
            $this->NodeList = [];
            foreach ($param["NodeList"] as $key => $value){
                $obj = new NodeVO();
                $obj->deserialize($value);
                array_push($this->NodeList, $obj);
            }
        }

        if (array_key_exists("EdgeList",$param) and $param["EdgeList"] !== null) {
            $this->EdgeList = [];
            foreach ($param["EdgeList"] as $key => $value){
                $obj = new EdgeVO();
                $obj->deserialize($value);
                array_push($this->EdgeList, $obj);
            }
        }
    }
}
