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
namespace TencentCloud\Workbuddyenterprise\V20260709\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 一级记忆（Agent 级或个人级）的概览与最近一次修改 / 导入
 *
 * @method boolean getVisible() 获取调用者是否可见该级记忆。Agent 级仅创建人与管理员可见，其他人为 false 且不含任何内容
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setVisible(boolean $Visible) 设置调用者是否可见该级记忆。Agent 级仅创建人与管理员可见，其他人为 false 且不含任何内容
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSummary() 获取平台已保存的概览，空串表示尚未生成或还没有记忆。只读已保存的，不触发重新生成，可能落后于最新写入
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSummary(string $Summary) 设置平台已保存的概览，空串表示尚未生成或还没有记忆。只读已保存的，不触发重新生成，可能落后于最新写入
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getGeneratedTime() 获取概览的生成时间（RFC3339，UTC）；没有概览时不返回
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setGeneratedTime(string $GeneratedTime) 设置概览的生成时间（RFC3339，UTC）；没有概览时不返回
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getSummaryUnavailable() 获取为 true 表示读取概览失败（平台暂时不可用），应提示稍后重试，不能当作“尚无概览”；最近一次修改 / 导入来自本地记录，不受影响
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSummaryUnavailable(boolean $SummaryUnavailable) 设置为 true 表示读取概览失败（平台暂时不可用），应提示稍后重试，不能当作“尚无概览”；最近一次修改 / 导入来自本地记录，不受影响
注意：此字段可能返回 null，表示取不到有效值。
 * @method MemoryEditStatus getLatestEdit() 获取最近一次对话修改；没修改过不返回
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLatestEdit(MemoryEditStatus $LatestEdit) 设置最近一次对话修改；没修改过不返回
注意：此字段可能返回 null，表示取不到有效值。
 * @method MemoryImportStatus getLatestImport() 获取最近一次导入；没导入过不返回
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLatestImport(MemoryImportStatus $LatestImport) 设置最近一次导入；没导入过不返回
注意：此字段可能返回 null，表示取不到有效值。
 */
class MemoryScopeSummary extends AbstractModel
{
    /**
     * @var boolean 调用者是否可见该级记忆。Agent 级仅创建人与管理员可见，其他人为 false 且不含任何内容
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Visible;

    /**
     * @var string 平台已保存的概览，空串表示尚未生成或还没有记忆。只读已保存的，不触发重新生成，可能落后于最新写入
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Summary;

    /**
     * @var string 概览的生成时间（RFC3339，UTC）；没有概览时不返回
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $GeneratedTime;

    /**
     * @var boolean 为 true 表示读取概览失败（平台暂时不可用），应提示稍后重试，不能当作“尚无概览”；最近一次修改 / 导入来自本地记录，不受影响
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SummaryUnavailable;

    /**
     * @var MemoryEditStatus 最近一次对话修改；没修改过不返回
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LatestEdit;

    /**
     * @var MemoryImportStatus 最近一次导入；没导入过不返回
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LatestImport;

    /**
     * @param boolean $Visible 调用者是否可见该级记忆。Agent 级仅创建人与管理员可见，其他人为 false 且不含任何内容
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Summary 平台已保存的概览，空串表示尚未生成或还没有记忆。只读已保存的，不触发重新生成，可能落后于最新写入
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $GeneratedTime 概览的生成时间（RFC3339，UTC）；没有概览时不返回
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $SummaryUnavailable 为 true 表示读取概览失败（平台暂时不可用），应提示稍后重试，不能当作“尚无概览”；最近一次修改 / 导入来自本地记录，不受影响
注意：此字段可能返回 null，表示取不到有效值。
     * @param MemoryEditStatus $LatestEdit 最近一次对话修改；没修改过不返回
注意：此字段可能返回 null，表示取不到有效值。
     * @param MemoryImportStatus $LatestImport 最近一次导入；没导入过不返回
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
        if (array_key_exists("Visible",$param) and $param["Visible"] !== null) {
            $this->Visible = $param["Visible"];
        }

        if (array_key_exists("Summary",$param) and $param["Summary"] !== null) {
            $this->Summary = $param["Summary"];
        }

        if (array_key_exists("GeneratedTime",$param) and $param["GeneratedTime"] !== null) {
            $this->GeneratedTime = $param["GeneratedTime"];
        }

        if (array_key_exists("SummaryUnavailable",$param) and $param["SummaryUnavailable"] !== null) {
            $this->SummaryUnavailable = $param["SummaryUnavailable"];
        }

        if (array_key_exists("LatestEdit",$param) and $param["LatestEdit"] !== null) {
            $this->LatestEdit = new MemoryEditStatus();
            $this->LatestEdit->deserialize($param["LatestEdit"]);
        }

        if (array_key_exists("LatestImport",$param) and $param["LatestImport"] !== null) {
            $this->LatestImport = new MemoryImportStatus();
            $this->LatestImport->deserialize($param["LatestImport"]);
        }
    }
}
