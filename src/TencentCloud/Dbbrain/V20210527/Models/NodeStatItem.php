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
namespace TencentCloud\Dbbrain\V20210527\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 节点维度的会话统计项（仅 TDStore 产品返回）。
 *
 * @method string getNodeId() 获取<p>节点ID。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNodeId(string $NodeId) 设置<p>节点ID。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getCount() 获取<p>总数。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCount(integer $Count) 设置<p>总数。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getRunning() 获取<p>活跃数。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRunning(integer $Running) 设置<p>活跃数。</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class NodeStatItem extends AbstractModel
{
    /**
     * @var string <p>节点ID。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NodeId;

    /**
     * @var integer <p>总数。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Count;

    /**
     * @var integer <p>活跃数。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Running;

    /**
     * @param string $NodeId <p>节点ID。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Count <p>总数。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Running <p>活跃数。</p>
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

        if (array_key_exists("Count",$param) and $param["Count"] !== null) {
            $this->Count = $param["Count"];
        }

        if (array_key_exists("Running",$param) and $param["Running"] !== null) {
            $this->Running = $param["Running"];
        }
    }
}
