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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 评测挂载路径配置
 *
 * @method string getMappingPath() 获取<p>挂载路径</p>
 * @method void setMappingPath(string $MappingPath) 设置<p>挂载路径</p>
 * @method string getType() 获取<p>类型</p>
 * @method void setType(string $Type) 设置<p>类型</p>
 * @method PublicDataSourceFS getPublicDataSource() 获取<p>数据源</p>
 * @method void setPublicDataSource(PublicDataSourceFS $PublicDataSource) 设置<p>数据源</p>
 * @method GooseFSx getGooseFSx() 获取<p>GooseFSx配置</p>
 * @method void setGooseFSx(GooseFSx $GooseFSx) 设置<p>GooseFSx配置</p>
 * @method DataSetConfig getPublicDataset() 获取<p>数据集配置</p>
 * @method void setPublicDataset(DataSetConfig $PublicDataset) 设置<p>数据集配置</p>
 * @method CosPathInfo getCosPathInfo() 获取<p>COS配置</p>
 * @method void setCosPathInfo(CosPathInfo $CosPathInfo) 设置<p>COS配置</p>
 * @method GooseFS getGooseFSSource() 获取<p>GooseFS配置</p>
 * @method void setGooseFSSource(GooseFS $GooseFSSource) 设置<p>GooseFS配置</p>
 * @method string getGooseFSxClientClusterId() 获取<p>用于 PublicDataset 和 PublicDataSource 中底层为 GooseFSx 的情况</p>
 * @method void setGooseFSxClientClusterId(string $GooseFSxClientClusterId) 设置<p>用于 PublicDataset 和 PublicDataSource 中底层为 GooseFSx 的情况</p>
 * @method boolean getReadOnly() 获取<p>是否只读</p>
 * @method void setReadOnly(boolean $ReadOnly) 设置<p>是否只读</p>
 */
class EvaluationMountSpec extends AbstractModel
{
    /**
     * @var string <p>挂载路径</p>
     */
    public $MappingPath;

    /**
     * @var string <p>类型</p>
     */
    public $Type;

    /**
     * @var PublicDataSourceFS <p>数据源</p>
     */
    public $PublicDataSource;

    /**
     * @var GooseFSx <p>GooseFSx配置</p>
     */
    public $GooseFSx;

    /**
     * @var DataSetConfig <p>数据集配置</p>
     */
    public $PublicDataset;

    /**
     * @var CosPathInfo <p>COS配置</p>
     */
    public $CosPathInfo;

    /**
     * @var GooseFS <p>GooseFS配置</p>
     */
    public $GooseFSSource;

    /**
     * @var string <p>用于 PublicDataset 和 PublicDataSource 中底层为 GooseFSx 的情况</p>
     */
    public $GooseFSxClientClusterId;

    /**
     * @var boolean <p>是否只读</p>
     */
    public $ReadOnly;

    /**
     * @param string $MappingPath <p>挂载路径</p>
     * @param string $Type <p>类型</p>
     * @param PublicDataSourceFS $PublicDataSource <p>数据源</p>
     * @param GooseFSx $GooseFSx <p>GooseFSx配置</p>
     * @param DataSetConfig $PublicDataset <p>数据集配置</p>
     * @param CosPathInfo $CosPathInfo <p>COS配置</p>
     * @param GooseFS $GooseFSSource <p>GooseFS配置</p>
     * @param string $GooseFSxClientClusterId <p>用于 PublicDataset 和 PublicDataSource 中底层为 GooseFSx 的情况</p>
     * @param boolean $ReadOnly <p>是否只读</p>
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
        if (array_key_exists("MappingPath",$param) and $param["MappingPath"] !== null) {
            $this->MappingPath = $param["MappingPath"];
        }

        if (array_key_exists("Type",$param) and $param["Type"] !== null) {
            $this->Type = $param["Type"];
        }

        if (array_key_exists("PublicDataSource",$param) and $param["PublicDataSource"] !== null) {
            $this->PublicDataSource = new PublicDataSourceFS();
            $this->PublicDataSource->deserialize($param["PublicDataSource"]);
        }

        if (array_key_exists("GooseFSx",$param) and $param["GooseFSx"] !== null) {
            $this->GooseFSx = new GooseFSx();
            $this->GooseFSx->deserialize($param["GooseFSx"]);
        }

        if (array_key_exists("PublicDataset",$param) and $param["PublicDataset"] !== null) {
            $this->PublicDataset = new DataSetConfig();
            $this->PublicDataset->deserialize($param["PublicDataset"]);
        }

        if (array_key_exists("CosPathInfo",$param) and $param["CosPathInfo"] !== null) {
            $this->CosPathInfo = new CosPathInfo();
            $this->CosPathInfo->deserialize($param["CosPathInfo"]);
        }

        if (array_key_exists("GooseFSSource",$param) and $param["GooseFSSource"] !== null) {
            $this->GooseFSSource = new GooseFS();
            $this->GooseFSSource->deserialize($param["GooseFSSource"]);
        }

        if (array_key_exists("GooseFSxClientClusterId",$param) and $param["GooseFSxClientClusterId"] !== null) {
            $this->GooseFSxClientClusterId = $param["GooseFSxClientClusterId"];
        }

        if (array_key_exists("ReadOnly",$param) and $param["ReadOnly"] !== null) {
            $this->ReadOnly = $param["ReadOnly"];
        }
    }
}
