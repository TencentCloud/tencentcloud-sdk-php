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
 * 多模态消息元素
 *
 * @method string getType() 获取<p>元素类型，支持：text、image_url。</p>
 * @method void setType(string $Type) 设置<p>元素类型，支持：text、image_url。</p>
 * @method string getText() 获取<p>文本内容，当 Type=text 时必填。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setText(string $Text) 设置<p>文本内容，当 Type=text 时必填。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method MessageImageUrl getImageUrl() 获取<p>图片引用，当 Type=image_url 时必填。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setImageUrl(MessageImageUrl $ImageUrl) 设置<p>图片引用，当 Type=image_url 时必填。</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class MessageContent extends AbstractModel
{
    /**
     * @var string <p>元素类型，支持：text、image_url。</p>
     */
    public $Type;

    /**
     * @var string <p>文本内容，当 Type=text 时必填。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Text;

    /**
     * @var MessageImageUrl <p>图片引用，当 Type=image_url 时必填。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ImageUrl;

    /**
     * @param string $Type <p>元素类型，支持：text、image_url。</p>
     * @param string $Text <p>文本内容，当 Type=text 时必填。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param MessageImageUrl $ImageUrl <p>图片引用，当 Type=image_url 时必填。</p>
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
        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("Text",$param) and $param["Text"] !== null) {
            $this->Text = $param["Text"];
        }

        if (array_key_exists("ImageUrl",$param) and $param["ImageUrl"] !== null) {
            $this->ImageUrl = new MessageImageUrl();
            $this->ImageUrl->deserialize($param["ImageUrl"]);
        }
    }
}
