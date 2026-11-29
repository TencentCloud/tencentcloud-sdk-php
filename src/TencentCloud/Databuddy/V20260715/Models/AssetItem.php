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
 * 资产标识项（公共结构，用于标识一个资产）
 *
 * @method string getAssetType() 获取<p>资产类型（必填，大小写不敏感，服务端自动转大写处理）；来源：SearchAsset 返回的 Items[].AssetType</p><p>枚举值：</p><ul><li>CATALOG：目录</li><li>SCHEMA：模式</li><li>VOLUME：卷</li><li>TABLE：表</li><li>VIEW：视图</li><li>FUNCTION：函数</li><li>MODEL：模型</li><li>MODEL_VERSION：模型版本</li><li>NOTEBOOK_FILE：笔记本</li><li>DASHBOARD：仪表板</li><li>CHAT_BI：ChatBI空间</li><li>FILE：文件</li><li>FOLDER：文件夹</li><li>GIT_FOLDER：Git文件夹</li><li>SQL_FILE：SQL文件</li><li>WORKFLOW：工作流</li><li>SCIENCE_EXPERIENCE：实验</li><li>SCIENCE_ML_SERVER：模型服务</li><li>JOB：离线数据接入任务</li><li>STREAM_TASK：实时数据接入任务</li><li>AGENT：智能体</li><li>METRIC：指标</li><li>SEMANTIC_MODEL：语义模型</li></ul>
 * @method void setAssetType(string $AssetType) 设置<p>资产类型（必填，大小写不敏感，服务端自动转大写处理）；来源：SearchAsset 返回的 Items[].AssetType</p><p>枚举值：</p><ul><li>CATALOG：目录</li><li>SCHEMA：模式</li><li>VOLUME：卷</li><li>TABLE：表</li><li>VIEW：视图</li><li>FUNCTION：函数</li><li>MODEL：模型</li><li>MODEL_VERSION：模型版本</li><li>NOTEBOOK_FILE：笔记本</li><li>DASHBOARD：仪表板</li><li>CHAT_BI：ChatBI空间</li><li>FILE：文件</li><li>FOLDER：文件夹</li><li>GIT_FOLDER：Git文件夹</li><li>SQL_FILE：SQL文件</li><li>WORKFLOW：工作流</li><li>SCIENCE_EXPERIENCE：实验</li><li>SCIENCE_ML_SERVER：模型服务</li><li>JOB：离线数据接入任务</li><li>STREAM_TASK：实时数据接入任务</li><li>AGENT：智能体</li><li>METRIC：指标</li><li>SEMANTIC_MODEL：语义模型</li></ul>
 * @method string getAssetGuid() 获取资产全局ID（必填）；来源：SearchAsset 返回的 Items[].AssetGuid
 * @method void setAssetGuid(string $AssetGuid) 设置资产全局ID（必填）；来源：SearchAsset 返回的 Items[].AssetGuid
 */
class AssetItem extends AbstractModel
{
    /**
     * @var string <p>资产类型（必填，大小写不敏感，服务端自动转大写处理）；来源：SearchAsset 返回的 Items[].AssetType</p><p>枚举值：</p><ul><li>CATALOG：目录</li><li>SCHEMA：模式</li><li>VOLUME：卷</li><li>TABLE：表</li><li>VIEW：视图</li><li>FUNCTION：函数</li><li>MODEL：模型</li><li>MODEL_VERSION：模型版本</li><li>NOTEBOOK_FILE：笔记本</li><li>DASHBOARD：仪表板</li><li>CHAT_BI：ChatBI空间</li><li>FILE：文件</li><li>FOLDER：文件夹</li><li>GIT_FOLDER：Git文件夹</li><li>SQL_FILE：SQL文件</li><li>WORKFLOW：工作流</li><li>SCIENCE_EXPERIENCE：实验</li><li>SCIENCE_ML_SERVER：模型服务</li><li>JOB：离线数据接入任务</li><li>STREAM_TASK：实时数据接入任务</li><li>AGENT：智能体</li><li>METRIC：指标</li><li>SEMANTIC_MODEL：语义模型</li></ul>
     */
    public $AssetType;

    /**
     * @var string 资产全局ID（必填）；来源：SearchAsset 返回的 Items[].AssetGuid
     */
    public $AssetGuid;

    /**
     * @param string $AssetType <p>资产类型（必填，大小写不敏感，服务端自动转大写处理）；来源：SearchAsset 返回的 Items[].AssetType</p><p>枚举值：</p><ul><li>CATALOG：目录</li><li>SCHEMA：模式</li><li>VOLUME：卷</li><li>TABLE：表</li><li>VIEW：视图</li><li>FUNCTION：函数</li><li>MODEL：模型</li><li>MODEL_VERSION：模型版本</li><li>NOTEBOOK_FILE：笔记本</li><li>DASHBOARD：仪表板</li><li>CHAT_BI：ChatBI空间</li><li>FILE：文件</li><li>FOLDER：文件夹</li><li>GIT_FOLDER：Git文件夹</li><li>SQL_FILE：SQL文件</li><li>WORKFLOW：工作流</li><li>SCIENCE_EXPERIENCE：实验</li><li>SCIENCE_ML_SERVER：模型服务</li><li>JOB：离线数据接入任务</li><li>STREAM_TASK：实时数据接入任务</li><li>AGENT：智能体</li><li>METRIC：指标</li><li>SEMANTIC_MODEL：语义模型</li></ul>
     * @param string $AssetGuid 资产全局ID（必填）；来源：SearchAsset 返回的 Items[].AssetGuid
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
        if (array_key_exists("AssetType",$param) and $param["AssetType"] !== null) {
            $this->AssetType = $param["AssetType"];
        }

        if (array_key_exists("AssetGuid",$param) and $param["AssetGuid"] !== null) {
            $this->AssetGuid = $param["AssetGuid"];
        }
    }
}
