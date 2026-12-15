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
 * Redis 产品的会话列表结果。Proxy 模式返回 Processes + ProxyCount；直连模式返回 Processes + NodeCount。
 *
 * @method array getProcesses() 获取<p>实时会话详情列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProcesses(array $Processes) 设置<p>实时会话详情列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getProxyCount() 获取<p>该实例的 Proxy 节点数量，可用于分页查询（仅在 proxy 模式下返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProxyCount(integer $ProxyCount) 设置<p>该实例的 Proxy 节点数量，可用于分页查询（仅在 proxy 模式下返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getNodeCount() 获取<p>该实例的 Node 节点数量，可用于分页查询（仅在直连模式下返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNodeCount(integer $NodeCount) 设置<p>该实例的 Node 节点数量，可用于分页查询（仅在直连模式下返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class RedisProcessResult extends AbstractModel
{
    /**
     * @var array <p>实时会话详情列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Processes;

    /**
     * @var integer <p>该实例的 Proxy 节点数量，可用于分页查询（仅在 proxy 模式下返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ProxyCount;

    /**
     * @var integer <p>该实例的 Node 节点数量，可用于分页查询（仅在直连模式下返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NodeCount;

    /**
     * @param array $Processes <p>实时会话详情列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $ProxyCount <p>该实例的 Proxy 节点数量，可用于分页查询（仅在 proxy 模式下返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $NodeCount <p>该实例的 Node 节点数量，可用于分页查询（仅在直连模式下返回）。</p>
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
        if (array_key_exists("Processes",$param) and $param["Processes"] !== null) {
            $this->Processes = [];
            foreach ($param["Processes"] as $key => $value){
                $obj = new RedisProcessItem();
                $obj->deserialize($value);
                array_push($this->Processes, $obj);
            }
        }

        if (array_key_exists("ProxyCount",$param) and $param["ProxyCount"] !== null) {
            $this->ProxyCount = $param["ProxyCount"];
        }

        if (array_key_exists("NodeCount",$param) and $param["NodeCount"] !== null) {
            $this->NodeCount = $param["NodeCount"];
        }
    }
}
