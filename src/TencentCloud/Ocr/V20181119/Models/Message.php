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
namespace TencentCloud\Ocr\V20181119\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 对话消息
 *
 * @method string getRole() 获取<p>角色，支持：system、user、assistant。</p><p>- system：系统提示词；</p><p>- user：用户提示词+图片输入；</p><p>- assistant：预留给未来多轮对话，当前请求中会被忽略。</p>
 * @method void setRole(string $Role) 设置<p>角色，支持：system、user、assistant。</p><p>- system：系统提示词；</p><p>- user：用户提示词+图片输入；</p><p>- assistant：预留给未来多轮对话，当前请求中会被忽略。</p>
 * @method string getContent() 获取<p>纯文本内容。与 Contents 二选一；若同时传递，Contents 优先。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setContent(string $Content) 设置<p>纯文本内容。与 Contents 二选一；若同时传递，Contents 优先。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getContents() 获取<p>多模态内容数组，支持文本+图片组合。与 Content 二选一；若同时传递，Contents 优先。推荐使用。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setContents(array $Contents) 设置<p>多模态内容数组，支持文本+图片组合。与 Content 二选一；若同时传递，Contents 优先。推荐使用。</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class Message extends AbstractModel
{
    /**
     * @var string <p>角色，支持：system、user、assistant。</p><p>- system：系统提示词；</p><p>- user：用户提示词+图片输入；</p><p>- assistant：预留给未来多轮对话，当前请求中会被忽略。</p>
     */
    public $Role;

    /**
     * @var string <p>纯文本内容。与 Contents 二选一；若同时传递，Contents 优先。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Content;

    /**
     * @var array <p>多模态内容数组，支持文本+图片组合。与 Content 二选一；若同时传递，Contents 优先。推荐使用。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Contents;

    /**
     * @param string $Role <p>角色，支持：system、user、assistant。</p><p>- system：系统提示词；</p><p>- user：用户提示词+图片输入；</p><p>- assistant：预留给未来多轮对话，当前请求中会被忽略。</p>
     * @param string $Content <p>纯文本内容。与 Contents 二选一；若同时传递，Contents 优先。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Contents <p>多模态内容数组，支持文本+图片组合。与 Content 二选一；若同时传递，Contents 优先。推荐使用。</p>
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
        if (array_key_exists("Role",$param) and $param["Role"] !== null) {
            $this->Role = $param["Role"];
        }

        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = $param["Content"];
        }

        if (array_key_exists("Contents",$param) and $param["Contents"] !== null) {
            $this->Contents = [];
            foreach ($param["Contents"] as $key => $value){
                $obj = new MessageContent();
                $obj->deserialize($value);
                array_push($this->Contents, $obj);
            }
        }
    }
}
