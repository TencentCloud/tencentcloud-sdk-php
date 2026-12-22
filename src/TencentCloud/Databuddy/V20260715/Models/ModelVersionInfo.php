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
namespace TencentCloud\Databuddy\V20260715\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 模型版本信息
 *
 * @method string getVersion() 获取<p>版本号</p>
 * @method void setVersion(string $Version) 设置<p>版本号</p>
 * @method string getUri() 获取<p>模型版本uri</p>
 * @method void setUri(string $Uri) 设置<p>模型版本uri</p>
 * @method string getComment() 获取<p>描述信息</p>
 * @method void setComment(string $Comment) 设置<p>描述信息</p>
 * @method array getProperties() 获取<p>扩展参数</p>
 * @method void setProperties(array $Properties) 设置<p>扩展参数</p>
 * @method array getAliases() 获取<p>别名</p>
 * @method void setAliases(array $Aliases) 设置<p>别名</p>
 * @method Audit getAudit() 获取<p>审计信息</p>
 * @method void setAudit(Audit $Audit) 设置<p>审计信息</p>
 * @method string getCatalogName() 获取<p>数据目录名</p>
 * @method void setCatalogName(string $CatalogName) 设置<p>数据目录名</p>
 * @method string getSchemaName() 获取<p>Schema名</p>
 * @method void setSchemaName(string $SchemaName) 设置<p>Schema名</p>
 * @method string getModelName() 获取<p>模型名字</p>
 * @method void setModelName(string $ModelName) 设置<p>模型名字</p>
 * @method array getTags() 获取<p>标签列表</p>
 * @method void setTags(array $Tags) 设置<p>标签列表</p>
 * @method string getAssetGuid() 获取<p>资产全局唯一ID</p>
 * @method void setAssetGuid(string $AssetGuid) 设置<p>资产全局唯一ID</p>
 */
class ModelVersionInfo extends AbstractModel
{
    /**
     * @var string <p>版本号</p>
     */
    public $Version;

    /**
     * @var string <p>模型版本uri</p>
     */
    public $Uri;

    /**
     * @var string <p>描述信息</p>
     */
    public $Comment;

    /**
     * @var array <p>扩展参数</p>
     */
    public $Properties;

    /**
     * @var array <p>别名</p>
     */
    public $Aliases;

    /**
     * @var Audit <p>审计信息</p>
     */
    public $Audit;

    /**
     * @var string <p>数据目录名</p>
     */
    public $CatalogName;

    /**
     * @var string <p>Schema名</p>
     */
    public $SchemaName;

    /**
     * @var string <p>模型名字</p>
     */
    public $ModelName;

    /**
     * @var array <p>标签列表</p>
     */
    public $Tags;

    /**
     * @var string <p>资产全局唯一ID</p>
     */
    public $AssetGuid;

    /**
     * @param string $Version <p>版本号</p>
     * @param string $Uri <p>模型版本uri</p>
     * @param string $Comment <p>描述信息</p>
     * @param array $Properties <p>扩展参数</p>
     * @param array $Aliases <p>别名</p>
     * @param Audit $Audit <p>审计信息</p>
     * @param string $CatalogName <p>数据目录名</p>
     * @param string $SchemaName <p>Schema名</p>
     * @param string $ModelName <p>模型名字</p>
     * @param array $Tags <p>标签列表</p>
     * @param string $AssetGuid <p>资产全局唯一ID</p>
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
        if (array_key_exists("Version",$param) and $param["Version"] !== null) {
            $this->Version = $param["Version"];
        }

        if (array_key_exists("Uri",$param) and $param["Uri"] !== null) {
            $this->Uri = $param["Uri"];
        }

        if (array_key_exists("Comment",$param) and $param["Comment"] !== null) {
            $this->Comment = $param["Comment"];
        }

        if (array_key_exists("Properties",$param) and $param["Properties"] !== null) {
            $this->Properties = [];
            foreach ($param["Properties"] as $key => $value){
                $obj = new KVPair();
                $obj->deserialize($value);
                array_push($this->Properties, $obj);
            }
        }

        if (array_key_exists("Aliases",$param) and $param["Aliases"] !== null) {
            $this->Aliases = $param["Aliases"];
        }

        if (array_key_exists("Audit",$param) and $param["Audit"] !== null) {
            $this->Audit = new Audit();
            $this->Audit->deserialize($param["Audit"]);
        }

        if (array_key_exists("CatalogName",$param) and $param["CatalogName"] !== null) {
            $this->CatalogName = $param["CatalogName"];
        }

        if (array_key_exists("SchemaName",$param) and $param["SchemaName"] !== null) {
            $this->SchemaName = $param["SchemaName"];
        }

        if (array_key_exists("ModelName",$param) and $param["ModelName"] !== null) {
            $this->ModelName = $param["ModelName"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new AssetTagVote();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("AssetGuid",$param) and $param["AssetGuid"] !== null) {
            $this->AssetGuid = $param["AssetGuid"];
        }
    }
}
