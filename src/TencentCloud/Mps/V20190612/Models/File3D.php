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
 * Query 返回的单个产物文件
 *
 * @method string getType() 获取<p>文件类型</p><p>枚举值：</p><ul><li>OBJ： 3D 通用交换格式（Wavefront OBJ）</li><li>OBJ_ZIP： OBJ 打包 ZIP（内含 obj、mtl 与贴图）</li><li>GLB： glTF 2.0 二进制</li><li>FBX： Autodesk FBX，仅 Submit 指定 ResultFormat=FBX 时返回</li></ul>
 * @method void setType(string $Type) 设置<p>文件类型</p><p>枚举值：</p><ul><li>OBJ： 3D 通用交换格式（Wavefront OBJ）</li><li>OBJ_ZIP： OBJ 打包 ZIP（内含 obj、mtl 与贴图）</li><li>GLB： glTF 2.0 二进制</li><li>FBX： Autodesk FBX，仅 Submit 指定 ResultFormat=FBX 时返回</li></ul>
 * @method string getUrl() 获取<p>文件下载 URL（临时签名，TTL 一般 24h）。若 Submit 传了 StoreCosParam 或默认转存成功，会改写为转存后的 COS URL。</p>
 * @method void setUrl(string $Url) 设置<p>文件下载 URL（临时签名，TTL 一般 24h）。若 Submit 传了 StoreCosParam 或默认转存成功，会改写为转存后的 COS URL。</p>
 * @method string getPreviewImageUrl() 获取<p>预览图 URL（若有）。OBJ / GLB 主产物会携带；FBX / OBJ_ZIP 不携带。转存后同样会改写为 COS URL。</p>
 * @method void setPreviewImageUrl(string $PreviewImageUrl) 设置<p>预览图 URL（若有）。OBJ / GLB 主产物会携带；FBX / OBJ_ZIP 不携带。转存后同样会改写为 COS URL。</p>
 */
class File3D extends AbstractModel
{
    /**
     * @var string <p>文件类型</p><p>枚举值：</p><ul><li>OBJ： 3D 通用交换格式（Wavefront OBJ）</li><li>OBJ_ZIP： OBJ 打包 ZIP（内含 obj、mtl 与贴图）</li><li>GLB： glTF 2.0 二进制</li><li>FBX： Autodesk FBX，仅 Submit 指定 ResultFormat=FBX 时返回</li></ul>
     */
    public $Type;

    /**
     * @var string <p>文件下载 URL（临时签名，TTL 一般 24h）。若 Submit 传了 StoreCosParam 或默认转存成功，会改写为转存后的 COS URL。</p>
     */
    public $Url;

    /**
     * @var string <p>预览图 URL（若有）。OBJ / GLB 主产物会携带；FBX / OBJ_ZIP 不携带。转存后同样会改写为 COS URL。</p>
     */
    public $PreviewImageUrl;

    /**
     * @param string $Type <p>文件类型</p><p>枚举值：</p><ul><li>OBJ： 3D 通用交换格式（Wavefront OBJ）</li><li>OBJ_ZIP： OBJ 打包 ZIP（内含 obj、mtl 与贴图）</li><li>GLB： glTF 2.0 二进制</li><li>FBX： Autodesk FBX，仅 Submit 指定 ResultFormat=FBX 时返回</li></ul>
     * @param string $Url <p>文件下载 URL（临时签名，TTL 一般 24h）。若 Submit 传了 StoreCosParam 或默认转存成功，会改写为转存后的 COS URL。</p>
     * @param string $PreviewImageUrl <p>预览图 URL（若有）。OBJ / GLB 主产物会携带；FBX / OBJ_ZIP 不携带。转存后同样会改写为 COS URL。</p>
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

        if (array_key_exists("Url",$param) and $param["Url"] !== null) {
            $this->Url = $param["Url"];
        }

        if (array_key_exists("PreviewImageUrl",$param) and $param["PreviewImageUrl"] !== null) {
            $this->PreviewImageUrl = $param["PreviewImageUrl"];
        }
    }
}
