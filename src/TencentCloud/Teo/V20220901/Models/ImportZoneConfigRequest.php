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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ImportZoneConfig请求参数结构体
 *
 * @method string getZoneId() 获取<p>站点 ID。</p>
 * @method void setZoneId(string $ZoneId) 设置<p>站点 ID。</p>
 * @method string getContent() 获取<p>待导入的配置内容，适用于快速导入的场景。要求采用 JSON 格式，按照 UTF-8 方式进行编码。配置内容可通过站点配置导出接口（ExportZoneConfig）获取。您可以单独导入「站点加速-全局加速配置」、「站点加速-规则引擎」或「站点加速-规则引擎-站点级自定义变量」，传入对应的字段即可，详情可以参考下方示例。注意：ExportZoneConfig 导出的 AccelerationDomain（加速域名配置）、Origin（源站配置）暂不支持通过本接口导入，若 Content 中包含上述配置内容，将导致导入失败。「站点加速-规则引擎-站点级自定义变量」对应字段 ZoneCustomVariables。Content 中未包含该字段时，将清空站点上已有的站点级自定义变量；该字段已传入，且 CustomVariables、CustomVariableOperations 均为空列表时，同样清空。版本管理发布或回滚到未包含该字段的版本时，也会清空站点级自定义变量，效果与回滚到当时未配置该项的版本一致。若 Content 已包含该字段，但上述两个子字段未同时给出，将导致导入失败。<br>注意：InputType 为 Content（或不传）时本参数必填，且不能超过 10 MB；为 UploadId 时不能传入</p>
 * @method void setContent(string $Content) 设置<p>待导入的配置内容，适用于快速导入的场景。要求采用 JSON 格式，按照 UTF-8 方式进行编码。配置内容可通过站点配置导出接口（ExportZoneConfig）获取。您可以单独导入「站点加速-全局加速配置」、「站点加速-规则引擎」或「站点加速-规则引擎-站点级自定义变量」，传入对应的字段即可，详情可以参考下方示例。注意：ExportZoneConfig 导出的 AccelerationDomain（加速域名配置）、Origin（源站配置）暂不支持通过本接口导入，若 Content 中包含上述配置内容，将导致导入失败。「站点加速-规则引擎-站点级自定义变量」对应字段 ZoneCustomVariables。Content 中未包含该字段时，将清空站点上已有的站点级自定义变量；该字段已传入，且 CustomVariables、CustomVariableOperations 均为空列表时，同样清空。版本管理发布或回滚到未包含该字段的版本时，也会清空站点级自定义变量，效果与回滚到当时未配置该项的版本一致。若 Content 已包含该字段，但上述两个子字段未同时给出，将导致导入失败。<br>注意：InputType 为 Content（或不传）时本参数必填，且不能超过 10 MB；为 UploadId 时不能传入</p>
 */
class ImportZoneConfigRequest extends AbstractModel
{
    /**
     * @var string <p>站点 ID。</p>
     */
    public $ZoneId;

    /**
     * @var string <p>待导入的配置内容，适用于快速导入的场景。要求采用 JSON 格式，按照 UTF-8 方式进行编码。配置内容可通过站点配置导出接口（ExportZoneConfig）获取。您可以单独导入「站点加速-全局加速配置」、「站点加速-规则引擎」或「站点加速-规则引擎-站点级自定义变量」，传入对应的字段即可，详情可以参考下方示例。注意：ExportZoneConfig 导出的 AccelerationDomain（加速域名配置）、Origin（源站配置）暂不支持通过本接口导入，若 Content 中包含上述配置内容，将导致导入失败。「站点加速-规则引擎-站点级自定义变量」对应字段 ZoneCustomVariables。Content 中未包含该字段时，将清空站点上已有的站点级自定义变量；该字段已传入，且 CustomVariables、CustomVariableOperations 均为空列表时，同样清空。版本管理发布或回滚到未包含该字段的版本时，也会清空站点级自定义变量，效果与回滚到当时未配置该项的版本一致。若 Content 已包含该字段，但上述两个子字段未同时给出，将导致导入失败。<br>注意：InputType 为 Content（或不传）时本参数必填，且不能超过 10 MB；为 UploadId 时不能传入</p>
     */
    public $Content;

    /**
     * @param string $ZoneId <p>站点 ID。</p>
     * @param string $Content <p>待导入的配置内容，适用于快速导入的场景。要求采用 JSON 格式，按照 UTF-8 方式进行编码。配置内容可通过站点配置导出接口（ExportZoneConfig）获取。您可以单独导入「站点加速-全局加速配置」、「站点加速-规则引擎」或「站点加速-规则引擎-站点级自定义变量」，传入对应的字段即可，详情可以参考下方示例。注意：ExportZoneConfig 导出的 AccelerationDomain（加速域名配置）、Origin（源站配置）暂不支持通过本接口导入，若 Content 中包含上述配置内容，将导致导入失败。「站点加速-规则引擎-站点级自定义变量」对应字段 ZoneCustomVariables。Content 中未包含该字段时，将清空站点上已有的站点级自定义变量；该字段已传入，且 CustomVariables、CustomVariableOperations 均为空列表时，同样清空。版本管理发布或回滚到未包含该字段的版本时，也会清空站点级自定义变量，效果与回滚到当时未配置该项的版本一致。若 Content 已包含该字段，但上述两个子字段未同时给出，将导致导入失败。<br>注意：InputType 为 Content（或不传）时本参数必填，且不能超过 10 MB；为 UploadId 时不能传入</p>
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
        if (array_key_exists("ZoneId",$param) and $param["ZoneId"] !== null) {
            $this->ZoneId = $param["ZoneId"];
        }

        if (array_key_exists("Content",$param) and $param["Content"] !== null) {
            $this->Content = $param["Content"];
        }
    }
}
