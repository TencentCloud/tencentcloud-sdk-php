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
namespace TencentCloud\Mps\V20190612\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 白模输入内容
 *
 * @method string getType() 获取<p>片段类型</p><p>枚举值：</p><ul><li>text： 提示词</li><li>image_url： 参考图片URL</li><li>blender_url： blender工程文件URL</li></ul>
 * @method void setType(string $Type) 设置<p>片段类型</p><p>枚举值：</p><ul><li>text： 提示词</li><li>image_url： 参考图片URL</li><li>blender_url： blender工程文件URL</li></ul>
 * @method string getText() 获取<p>文本内容（type=&quot;text&quot; 时必填）</p>
 * @method void setText(string $Text) 设置<p>文本内容（type=&quot;text&quot; 时必填）</p>
 * @method string getUrl() 获取<p>URL地址内容</p>
 * @method void setUrl(string $Url) 设置<p>URL地址内容</p>
 */
class WhiteModelContent extends AbstractModel
{
    /**
     * @var string <p>片段类型</p><p>枚举值：</p><ul><li>text： 提示词</li><li>image_url： 参考图片URL</li><li>blender_url： blender工程文件URL</li></ul>
     */
    public $Type;

    /**
     * @var string <p>文本内容（type=&quot;text&quot; 时必填）</p>
     */
    public $Text;

    /**
     * @var string <p>URL地址内容</p>
     */
    public $Url;

    /**
     * @param string $Type <p>片段类型</p><p>枚举值：</p><ul><li>text： 提示词</li><li>image_url： 参考图片URL</li><li>blender_url： blender工程文件URL</li></ul>
     * @param string $Text <p>文本内容（type=&quot;text&quot; 时必填）</p>
     * @param string $Url <p>URL地址内容</p>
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

        if (array_key_exists("Url",$param) and $param["Url"] !== null) {
            $this->Url = $param["Url"];
        }
    }
}
