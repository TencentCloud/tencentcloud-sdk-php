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
 * 一条待审变更
 *
 * @method string getChangeId() 获取<p>变更 ID，使用 kinfra 返回的 ID，只在所属进化记录下有效</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setChangeId(string $ChangeId) 设置<p>变更 ID，使用 kinfra 返回的 ID，只在所属进化记录下有效</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getOperation() 获取<p>变更操作：ADD / UPDATE / DELETE。UPDATE / DELETE 暂无目标条目 ID 与修改前正文</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOperation(string $Operation) 设置<p>变更操作：ADD / UPDATE / DELETE。UPDATE / DELETE 暂无目标条目 ID 与修改前正文</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDomain() 获取<p>领域标识（平台 kebab-case 标识，中文展示名的映射待定）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDomain(string $Domain) 设置<p>领域标识（平台 kebab-case 标识，中文展示名的映射待定）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTopic() 获取<p>主题标识（平台 kebab-case 标识）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTopic(string $Topic) 设置<p>主题标识（平台 kebab-case 标识）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTitle() 获取<p>标题</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTitle(string $Title) 设置<p>标题</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getBody() 获取<p>正文</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBody(string $Body) 设置<p>正文</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRationale() 获取<p>变更理由</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRationale(string $Rationale) 设置<p>变更理由</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getSupportCount() 获取<p>支持这条变更的人数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSupportCount(integer $SupportCount) 设置<p>支持这条变更的人数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getRejected() 获取<p>true 表示本条在本轮不发布</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRejected(boolean $Rejected) 设置<p>true 表示本条在本轮不发布</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getRejectReason() 获取<p>驳回原因，Rejected 为 true 时有值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRejectReason(string $RejectReason) 设置<p>驳回原因，Rejected 为 true 时有值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getSourceSet() 获取<p>脱敏来源</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSourceSet(array $SourceSet) 设置<p>脱敏来源</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getConflictGroupSet() 获取<p>冲突组；一条变更可以有多个</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setConflictGroupSet(array $ConflictGroupSet) 设置<p>冲突组；一条变更可以有多个</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class MemoryEvolutionChange extends AbstractModel
{
    /**
     * @var string <p>变更 ID，使用 kinfra 返回的 ID，只在所属进化记录下有效</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ChangeId;

    /**
     * @var string <p>变更操作：ADD / UPDATE / DELETE。UPDATE / DELETE 暂无目标条目 ID 与修改前正文</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Operation;

    /**
     * @var string <p>领域标识（平台 kebab-case 标识，中文展示名的映射待定）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Domain;

    /**
     * @var string <p>主题标识（平台 kebab-case 标识）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Topic;

    /**
     * @var string <p>标题</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Title;

    /**
     * @var string <p>正文</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Body;

    /**
     * @var string <p>变更理由</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Rationale;

    /**
     * @var integer <p>支持这条变更的人数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SupportCount;

    /**
     * @var boolean <p>true 表示本条在本轮不发布</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Rejected;

    /**
     * @var string <p>驳回原因，Rejected 为 true 时有值</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $RejectReason;

    /**
     * @var array <p>脱敏来源</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SourceSet;

    /**
     * @var array <p>冲突组；一条变更可以有多个</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ConflictGroupSet;

    /**
     * @param string $ChangeId <p>变更 ID，使用 kinfra 返回的 ID，只在所属进化记录下有效</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Operation <p>变更操作：ADD / UPDATE / DELETE。UPDATE / DELETE 暂无目标条目 ID 与修改前正文</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Domain <p>领域标识（平台 kebab-case 标识，中文展示名的映射待定）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Topic <p>主题标识（平台 kebab-case 标识）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Title <p>标题</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Body <p>正文</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Rationale <p>变更理由</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $SupportCount <p>支持这条变更的人数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $Rejected <p>true 表示本条在本轮不发布</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $RejectReason <p>驳回原因，Rejected 为 true 时有值</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $SourceSet <p>脱敏来源</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $ConflictGroupSet <p>冲突组；一条变更可以有多个</p>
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
        if (array_key_exists("ChangeId",$param) and $param["ChangeId"] !== null) {
            $this->ChangeId = $param["ChangeId"];
        }

        if (array_key_exists("Operation",$param) and $param["Operation"] !== null) {
            $this->Operation = $param["Operation"];
        }

        if (array_key_exists("Domain",$param) and $param["Domain"] !== null) {
            $this->Domain = $param["Domain"];
        }

        if (array_key_exists("Topic",$param) and $param["Topic"] !== null) {
            $this->Topic = $param["Topic"];
        }

        if (array_key_exists("Title",$param) and $param["Title"] !== null) {
            $this->Title = $param["Title"];
        }

        if (array_key_exists("Body",$param) and $param["Body"] !== null) {
            $this->Body = $param["Body"];
        }

        if (array_key_exists("Rationale",$param) and $param["Rationale"] !== null) {
            $this->Rationale = $param["Rationale"];
        }

        if (array_key_exists("SupportCount",$param) and $param["SupportCount"] !== null) {
            $this->SupportCount = $param["SupportCount"];
        }

        if (array_key_exists("Rejected",$param) and $param["Rejected"] !== null) {
            $this->Rejected = $param["Rejected"];
        }

        if (array_key_exists("RejectReason",$param) and $param["RejectReason"] !== null) {
            $this->RejectReason = $param["RejectReason"];
        }

        if (array_key_exists("SourceSet",$param) and $param["SourceSet"] !== null) {
            $this->SourceSet = [];
            foreach ($param["SourceSet"] as $key => $value){
                $obj = new MemoryEvolutionSource();
                $obj->deserialize($value);
                array_push($this->SourceSet, $obj);
            }
        }

        if (array_key_exists("ConflictGroupSet",$param) and $param["ConflictGroupSet"] !== null) {
            $this->ConflictGroupSet = [];
            foreach ($param["ConflictGroupSet"] as $key => $value){
                $obj = new MemoryEvolutionConflict();
                $obj->deserialize($value);
                array_push($this->ConflictGroupSet, $obj);
            }
        }
    }
}
