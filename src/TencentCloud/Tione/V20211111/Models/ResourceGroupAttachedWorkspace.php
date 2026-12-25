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
 * 资源组关联的工作空间信息
 *
 * @method string getTiProjectId() 获取<p>工作空间ID</p>
 * @method void setTiProjectId(string $TiProjectId) 设置<p>工作空间ID</p>
 * @method string getTiProjectName() 获取<p>工作空间名</p>
 * @method void setTiProjectName(string $TiProjectName) 设置<p>工作空间名</p>
 * @method array getRunningJobs() 获取<p>资源组在当前工作空间下占用资源的任务列表</p>
 * @method void setRunningJobs(array $RunningJobs) 设置<p>资源组在当前工作空间下占用资源的任务列表</p>
 */
class ResourceGroupAttachedWorkspace extends AbstractModel
{
    /**
     * @var string <p>工作空间ID</p>
     */
    public $TiProjectId;

    /**
     * @var string <p>工作空间名</p>
     */
    public $TiProjectName;

    /**
     * @var array <p>资源组在当前工作空间下占用资源的任务列表</p>
     */
    public $RunningJobs;

    /**
     * @param string $TiProjectId <p>工作空间ID</p>
     * @param string $TiProjectName <p>工作空间名</p>
     * @param array $RunningJobs <p>资源组在当前工作空间下占用资源的任务列表</p>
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
        if (array_key_exists("TiProjectId",$param) and $param["TiProjectId"] !== null) {
            $this->TiProjectId = $param["TiProjectId"];
        }

        if (array_key_exists("TiProjectName",$param) and $param["TiProjectName"] !== null) {
            $this->TiProjectName = $param["TiProjectName"];
        }

        if (array_key_exists("RunningJobs",$param) and $param["RunningJobs"] !== null) {
            $this->RunningJobs = [];
            foreach ($param["RunningJobs"] as $key => $value){
                $obj = new JobBrief();
                $obj->deserialize($value);
                array_push($this->RunningJobs, $obj);
            }
        }
    }
}
