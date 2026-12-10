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
 * 消息中的文本片段或附件引用，按顺序组成用户可见内容。
 *
 * @method string getType() 获取<p>内容块类型，用于区分文本和附件。</p><p>枚举值：</p><ul><li>TEXT： 文本内容块，使用 Text 字段。</li><li>ATTACHMENT： 附件内容块，使用 ArtifactId 和 FileName 字段。</li></ul>
 * @method void setType(string $Type) 设置<p>内容块类型，用于区分文本和附件。</p><p>枚举值：</p><ul><li>TEXT： 文本内容块，使用 Text 字段。</li><li>ATTACHMENT： 附件内容块，使用 ArtifactId 和 FileName 字段。</li></ul>
 * @method string getText() 获取<p>文本内容块的文本；Type 为 TEXT 时用于按顺序展示用户输入。</p>
 * @method void setText(string $Text) 设置<p>文本内容块的文本；Type 为 TEXT 时用于按顺序展示用户输入。</p>
 * @method string getArtifactId() 获取<p>附件对应的会话物料 ID，Type 为 ATTACHMENT 时用于识别附件并获取下载链接。</p>
 * @method void setArtifactId(string $ArtifactId) 设置<p>附件对应的会话物料 ID，Type 为 ATTACHMENT 时用于识别附件并获取下载链接。</p>
 * @method string getFileName() 获取<p>附件展示文件名，Type 为 ATTACHMENT 时可用于展示文件控件。</p>
 * @method void setFileName(string $FileName) 设置<p>附件展示文件名，Type 为 ATTACHMENT 时可用于展示文件控件。</p>
 */
class MessageEventContentBlock extends AbstractModel
{
    /**
     * @var string <p>内容块类型，用于区分文本和附件。</p><p>枚举值：</p><ul><li>TEXT： 文本内容块，使用 Text 字段。</li><li>ATTACHMENT： 附件内容块，使用 ArtifactId 和 FileName 字段。</li></ul>
     */
    public $Type;

    /**
     * @var string <p>文本内容块的文本；Type 为 TEXT 时用于按顺序展示用户输入。</p>
     */
    public $Text;

    /**
     * @var string <p>附件对应的会话物料 ID，Type 为 ATTACHMENT 时用于识别附件并获取下载链接。</p>
     */
    public $ArtifactId;

    /**
     * @var string <p>附件展示文件名，Type 为 ATTACHMENT 时可用于展示文件控件。</p>
     */
    public $FileName;

    /**
     * @param string $Type <p>内容块类型，用于区分文本和附件。</p><p>枚举值：</p><ul><li>TEXT： 文本内容块，使用 Text 字段。</li><li>ATTACHMENT： 附件内容块，使用 ArtifactId 和 FileName 字段。</li></ul>
     * @param string $Text <p>文本内容块的文本；Type 为 TEXT 时用于按顺序展示用户输入。</p>
     * @param string $ArtifactId <p>附件对应的会话物料 ID，Type 为 ATTACHMENT 时用于识别附件并获取下载链接。</p>
     * @param string $FileName <p>附件展示文件名，Type 为 ATTACHMENT 时可用于展示文件控件。</p>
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

        if (array_key_exists("ArtifactId",$param) and $param["ArtifactId"] !== null) {
            $this->ArtifactId = $param["ArtifactId"];
        }

        if (array_key_exists("FileName",$param) and $param["FileName"] !== null) {
            $this->FileName = $param["FileName"];
        }
    }
}
