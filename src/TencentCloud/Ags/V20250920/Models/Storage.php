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
namespace TencentCloud\Ags\V20250920\Models;
use TencentCloud\Common\AbstractModel;

/**
 * Volume 真实存储信息；Cos、Cfs 等类型字段必须且只能设置一个
 *
 * @method CosSource getCos() 获取<p>真实 COS 存储来源</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCos(CosSource $Cos) 设置<p>真实 COS 存储来源</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method CfsSource getCfs() 获取<p>真实 CFS 存储来源</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCfs(CfsSource $Cfs) 设置<p>真实 CFS 存储来源</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method AgentCbsSource getAgentCbs() 获取<p>AgentCBS 配置</p>
 * @method void setAgentCbs(AgentCbsSource $AgentCbs) 设置<p>AgentCBS 配置</p>
 */
class Storage extends AbstractModel
{
    /**
     * @var CosSource <p>真实 COS 存储来源</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Cos;

    /**
     * @var CfsSource <p>真实 CFS 存储来源</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Cfs;

    /**
     * @var AgentCbsSource <p>AgentCBS 配置</p>
     */
    public $AgentCbs;

    /**
     * @param CosSource $Cos <p>真实 COS 存储来源</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param CfsSource $Cfs <p>真实 CFS 存储来源</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param AgentCbsSource $AgentCbs <p>AgentCBS 配置</p>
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
        if (array_key_exists("Cos",$param) and $param["Cos"] !== null) {
            $this->Cos = new CosSource();
            $this->Cos->deserialize($param["Cos"]);
        }

        if (array_key_exists("Cfs",$param) and $param["Cfs"] !== null) {
            $this->Cfs = new CfsSource();
            $this->Cfs->deserialize($param["Cfs"]);
        }

        if (array_key_exists("AgentCbs",$param) and $param["AgentCbs"] !== null) {
            $this->AgentCbs = new AgentCbsSource();
            $this->AgentCbs->deserialize($param["AgentCbs"]);
        }
    }
}
