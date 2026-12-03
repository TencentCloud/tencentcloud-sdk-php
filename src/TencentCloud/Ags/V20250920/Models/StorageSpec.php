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
 * VolumeTemplate 存储规格；Cos、Cfs 等类型字段必须且只能设置一个
 *
 * @method CosSpec getCos() 获取<p>COS 模板存储规格。</p><p>入参限制：StorageType 为 Cos 时使用，与 Cfs、AgentCbs 互斥。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCos(CosSpec $Cos) 设置<p>COS 模板存储规格。</p><p>入参限制：StorageType 为 Cos 时使用，与 Cfs、AgentCbs 互斥。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method CfsSpec getCfs() 获取<p>CFS 模板存储规格。</p><p>入参限制：StorageType 为 Cfs 时使用，与 Cos、AgentCbs 互斥。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCfs(CfsSpec $Cfs) 设置<p>CFS 模板存储规格。</p><p>入参限制：StorageType 为 Cfs 时使用，与 Cos、AgentCbs 互斥。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method AgentCbsSpec getAgentCbs() 获取<p>AgentCBS 模板存储规格。</p><p>入参限制：StorageType 为 AgentCbs 时使用，与 Cos、Cfs 互斥。</p>
 * @method void setAgentCbs(AgentCbsSpec $AgentCbs) 设置<p>AgentCBS 模板存储规格。</p><p>入参限制：StorageType 为 AgentCbs 时使用，与 Cos、Cfs 互斥。</p>
 */
class StorageSpec extends AbstractModel
{
    /**
     * @var CosSpec <p>COS 模板存储规格。</p><p>入参限制：StorageType 为 Cos 时使用，与 Cfs、AgentCbs 互斥。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Cos;

    /**
     * @var CfsSpec <p>CFS 模板存储规格。</p><p>入参限制：StorageType 为 Cfs 时使用，与 Cos、AgentCbs 互斥。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Cfs;

    /**
     * @var AgentCbsSpec <p>AgentCBS 模板存储规格。</p><p>入参限制：StorageType 为 AgentCbs 时使用，与 Cos、Cfs 互斥。</p>
     */
    public $AgentCbs;

    /**
     * @param CosSpec $Cos <p>COS 模板存储规格。</p><p>入参限制：StorageType 为 Cos 时使用，与 Cfs、AgentCbs 互斥。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param CfsSpec $Cfs <p>CFS 模板存储规格。</p><p>入参限制：StorageType 为 Cfs 时使用，与 Cos、AgentCbs 互斥。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param AgentCbsSpec $AgentCbs <p>AgentCBS 模板存储规格。</p><p>入参限制：StorageType 为 AgentCbs 时使用，与 Cos、Cfs 互斥。</p>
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
            $this->Cos = new CosSpec();
            $this->Cos->deserialize($param["Cos"]);
        }

        if (array_key_exists("Cfs",$param) and $param["Cfs"] !== null) {
            $this->Cfs = new CfsSpec();
            $this->Cfs->deserialize($param["Cfs"]);
        }

        if (array_key_exists("AgentCbs",$param) and $param["AgentCbs"] !== null) {
            $this->AgentCbs = new AgentCbsSpec();
            $this->AgentCbs->deserialize($param["AgentCbs"]);
        }
    }
}
