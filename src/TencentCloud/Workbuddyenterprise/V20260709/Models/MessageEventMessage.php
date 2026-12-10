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
 * 消息内容
 *
 * @method string getContent() 获取<p>文本内容</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setContent(string $Content) 设置<p>文本内容</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method TokenUsage getTokenUsage() 获取<p>Token用量</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTokenUsage(TokenUsage $TokenUsage) 设置<p>Token用量</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getContentBlockSet() 获取<p>用户消息的有序内容块列表，包含文本和附件。</p><p>按顺序渲染各内容块；Type 为 TEXT 时显示 Text，为 ATTACHMENT 时可根据 FileName 和 ArtifactId 显示附件控件。有内容块时避免重复渲染 Content；内容块缺省时回退显示 Content。旧消息只有文件名时不能从文本推断附件 ID。</p>
 * @method void setContentBlockSet(array $ContentBlockSet) 设置<p>用户消息的有序内容块列表，包含文本和附件。</p><p>按顺序渲染各内容块；Type 为 TEXT 时显示 Text，为 ATTACHMENT 时可根据 FileName 和 ArtifactId 显示附件控件。有内容块时避免重复渲染 Content；内容块缺省时回退显示 Content。旧消息只有文件名时不能从文本推断附件 ID。</p>
 */
class MessageEventMessage extends AbstractModel
{
    /**
     * @var string <p>文本内容</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Content;

    /**
     * @var TokenUsage <p>Token用量</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TokenUsage;

    /**
     * @var array <p>用户消息的有序内容块列表，包含文本和附件。</p><p>按顺序渲染各内容块；Type 为 TEXT 时显示 Text，为 ATTACHMENT 时可根据 FileName 和 ArtifactId 显示附件控件。有内容块时避免重复渲染 Content；内容块缺省时回退显示 Content。旧消息只有文件名时不能从文本推断附件 ID。</p>
     */
    public $ContentBlockSet;

    /**
     * @param string $Content <p>文本内容</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param TokenUsage $TokenUsage <p>Token用量</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $ContentBlockSet <p>用户消息的有序内容块列表，包含文本和附件。</p><p>按顺序渲染各内容块；Type 为 TEXT 时显示 Text，为 ATTACHMENT 时可根据 FileName 和 ArtifactId 显示附件控件。有内容块时避免重复渲染 Content；内容块缺省时回退显示 Content。旧消息只有文件名时不能从文本推断附件 ID。</p>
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
        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = $param["Content"];
        }

        if (array_key_exists("TokenUsage",$param) and $param["TokenUsage"] !== null) {
            $this->TokenUsage = new TokenUsage();
            $this->TokenUsage->deserialize($param["TokenUsage"]);
        }

        if (array_key_exists("ContentBlockSet",$param) and $param["ContentBlockSet"] !== null) {
            $this->ContentBlockSet = [];
            foreach ($param["ContentBlockSet"] as $key => $value){
                $obj = new MessageEventContentBlock();
                $obj->deserialize($value);
                array_push($this->ContentBlockSet, $obj);
            }
        }
    }
}
