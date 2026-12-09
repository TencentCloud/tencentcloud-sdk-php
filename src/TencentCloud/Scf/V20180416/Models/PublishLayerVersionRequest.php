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
namespace TencentCloud\Scf\V20180416\Models;
use TencentCloud\Common\AbstractModel;

/**
 * PublishLayerVersion请求参数结构体
 *
 * @method string getLayerName() 获取<p>层名称，支持26个英文字母大小写、数字、连接符和下划线，第一个字符只能以字母开头，最后一个字符不能为连接符或者下划线，名称长度为 2–60 个字符</p>
 * @method void setLayerName(string $LayerName) 设置<p>层名称，支持26个英文字母大小写、数字、连接符和下划线，第一个字符只能以字母开头，最后一个字符不能为连接符或者下划线，名称长度为 2–60 个字符</p>
 * @method array getCompatibleRuntimes() 获取<p>层适用的运行时，可多选，可选的值对应函数的 Runtime 可选值。</p>
 * @method void setCompatibleRuntimes(array $CompatibleRuntimes) 设置<p>层适用的运行时，可多选，可选的值对应函数的 Runtime 可选值。</p>
 * @method Code getContent() 获取<p>层的文件来源或文件内容</p>
 * @method void setContent(Code $Content) 设置<p>层的文件来源或文件内容</p>
 * @method string getDescription() 获取<p>层的版本的描述</p>
 * @method void setDescription(string $Description) 设置<p>层的版本的描述</p>
 * @method string getLicenseInfo() 获取<p>层的软件许可证</p>
 * @method void setLicenseInfo(string $LicenseInfo) 设置<p>层的软件许可证</p>
 * @method array getTags() 获取<p>层Tag 参数，以键值对数组形式传入</p>
 * @method void setTags(array $Tags) 设置<p>层Tag 参数，以键值对数组形式传入</p>
 */
class PublishLayerVersionRequest extends AbstractModel
{
    /**
     * @var string <p>层名称，支持26个英文字母大小写、数字、连接符和下划线，第一个字符只能以字母开头，最后一个字符不能为连接符或者下划线，名称长度为 2–60 个字符</p>
     */
    public $LayerName;

    /**
     * @var array <p>层适用的运行时，可多选，可选的值对应函数的 Runtime 可选值。</p>
     */
    public $CompatibleRuntimes;

    /**
     * @var Code <p>层的文件来源或文件内容</p>
     */
    public $Content;

    /**
     * @var string <p>层的版本的描述</p>
     */
    public $Description;

    /**
     * @var string <p>层的软件许可证</p>
     */
    public $LicenseInfo;

    /**
     * @var array <p>层Tag 参数，以键值对数组形式传入</p>
     */
    public $Tags;

    /**
     * @param string $LayerName <p>层名称，支持26个英文字母大小写、数字、连接符和下划线，第一个字符只能以字母开头，最后一个字符不能为连接符或者下划线，名称长度为 2–60 个字符</p>
     * @param array $CompatibleRuntimes <p>层适用的运行时，可多选，可选的值对应函数的 Runtime 可选值。</p>
     * @param Code $Content <p>层的文件来源或文件内容</p>
     * @param string $Description <p>层的版本的描述</p>
     * @param string $LicenseInfo <p>层的软件许可证</p>
     * @param array $Tags <p>层Tag 参数，以键值对数组形式传入</p>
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
        if (array_key_exists("LayerName",$param) and $param["LayerName"] !== null) {
            $this->LayerName = $param["LayerName"];
        }

        if (array_key_exists("CompatibleRuntimes",$param) and $param["CompatibleRuntimes"] !== null) {
            $this->CompatibleRuntimes = $param["CompatibleRuntimes"];
        }

        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = new Code();
            $this->Content->deserialize($param["Content"]);
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("LicenseInfo",$param) and $param["LicenseInfo"] !== null) {
            $this->LicenseInfo = $param["LicenseInfo"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }
    }
}
